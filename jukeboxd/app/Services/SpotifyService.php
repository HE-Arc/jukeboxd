<?php

namespace App\Services;

use App\Models\Album;
use App\Models\Artist;
use Exception;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SpotifyService
{
    protected string $authUrl = 'https://accounts.spotify.com/api/token';
    protected string $apiUrl = 'https://api.spotify.com/v1';

    /**
     * Get a Spotify token using the clients credential flow
     * Caches the token to avoid redundant authentication requests.
     */
    public function getAccessToken(): string
    {
        return Cache::remember('spotify_access_token', 3500, function () {
            $clientId = config('services.spotify.client_id');
            $clientSecret = config('services.spotify.client_secret');

            if (empty($clientId) || empty($clientSecret)) {
                throw new Exception('Spotify Client ID or Client Secret is missing in configuration.');
            }

            $response = Http::asForm()
                ->withBasicAuth($clientId, $clientSecret)
                ->post($this->authUrl, [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->failed()) {
                throw new Exception('Failed to authenticate with Spotify API: ' . $response->body());
            }

            return $response->json('access_token');
        });
    }

    /**
     * Get a pre-configured HTTP client with the Bearer token and base API URL.
     */
    public function client(): PendingRequest
    {
        return Http::withToken($this->getAccessToken())
            ->baseUrl($this->apiUrl);
    }

    /**
     * Search for albums on Spotify and normalize the results with automatic caching.
     *
     * @return array<int, array{id: string, title: string, artist: string, cover_url: string|null, year: string|null}>
     */
    public function search(string $query, int $limit = 10): array
    {
        $query = trim($query);

        if (mb_strlen($query) < 2) {
            return [];
        }

        $safeLimit = max(1, min(10, $limit));
        $cacheKey = 'spotify_search_' . md5(mb_strtolower($query)) . "_{$safeLimit}";

        return Cache::remember($cacheKey, now()->addHour(), function () use ($query, $safeLimit) {
            $response = $this->client()->get('/search', [
                'q' => $query,
                'type' => 'album,artist',
                'limit' => $safeLimit,
            ]);

            if ($response->failed()) {
                return [];
            }

            return collect($response->json('albums.items', []))->map(fn (array $album): array => [
                'id' => $album['id'],
                'title' => $album['name'],
                'artist' => collect($album['artists'] ?? [])->pluck('name')->implode(', '),
                'cover_url' => $album['images'][0]['url'] ?? null,
                'year' => !empty($album['release_date']) ? substr($album['release_date'], 0, 4) : null,
            ])->all();
        });
    }

    /**
     * Find an album in local database or fetch it from Spotify and store it
     */
    public function findOrCreateAlbum(string $spotifyAlbumId): ?Album
    {
        $existing = Album::find($spotifyAlbumId);
        if ($existing && $existing->tracks !== null) {
            return $existing;
        }

        $response = $this->client()->get("/albums/{$spotifyAlbumId}");

        if ($response->failed()) {
            return $existing;
        }

        $data = $response->json();
        $primaryArtist = $data['artists'][0] ?? null;

        if (!$primaryArtist || empty($data['id'])) {
            return $existing;
        }

        $artist = Artist::firstOrCreate(
            ['spotify_artist_id' => $primaryArtist['id']],
            ['name' => $primaryArtist['name']]
        );

        $rawDate = $data['release_date'] ?? '1970-01-01';
        $releaseDate = match (strlen($rawDate)) {
            4 => "{$rawDate}-01-01",
            7 => "{$rawDate}-01",
            default => $rawDate,
        };

        $tracks = collect($data['tracks']['items'] ?? [])->map(fn (array $track): array => [
            'id' => $track['id'] ?? null,
            'track_number' => $track['track_number'] ?? 1,
            'name' => $track['name'] ?? '',
            'duration_ms' => (int) ($track['duration_ms'] ?? 0),
            'explicit' => (bool) ($track['explicit'] ?? false),
            'artists' => collect($track['artists'] ?? [])->pluck('name')->implode(', '),
            'spotify_url' => $track['external_urls']['spotify'] ?? null,
        ])->all();

        $copyrights = collect($data['copyrights'] ?? [])->pluck('text')->unique()->implode(' • ');

        return Album::updateOrCreate(
            ['spotify_album_id' => $data['id']],
            [
                'title' => $data['name'],
                'cover_url' => $data['images'][0]['url'] ?? '',
                'release_date' => $releaseDate,
                'spotify_artist_id' => $artist->spotify_artist_id,
                'album_type' => $data['album_type'] ?? 'album',
                'total_tracks' => (int) ($data['total_tracks'] ?? count($tracks)),
                'label' => $data['label'] ?? null,
                'popularity' => isset($data['popularity']) ? (int) $data['popularity'] : null,
                'spotify_url' => $data['external_urls']['spotify'] ?? null,
                'copyrights' => $copyrights ?: null,
                'tracks' => $tracks,
            ]
        );
    }

    /**
     * Get or generate the daily album guessing challenge for a given date (YYYY-MM-DD).
     *
     * @return array{
     *     date: string,
     *     album_id: string,
     *     title: string,
     *     artist: string,
     *     cover_url: string,
     *     clues: array<int, array{type: string, label: string, value: string}>
     * }|null
     */
    public function getDailyChallenge(?string $date = null): ?array
    {
        $date = $date ?? now()->toDateString();

        return Cache::remember("daily_challenge_{$date}", now()->addDays(2), function () use ($date): ?array {
            $pool = $this->popularArtistsPool();
            $poolCount = count($pool);
            $seed = abs(crc32('jukeboxd_daily_' . $date));
            $startIndex = $seed % $poolCount;

            // Try up to 8 deterministic candidates from the pool in case an API call yields no studio album
            for ($attempt = 0; $attempt < 8; $attempt++) {
                $entry = $pool[($startIndex + $attempt * 7) % $poolCount];
                $artistName = $entry['name'];

                $response = $this->client()->get('/search', [
                    'q' => $artistName,
                    'type' => 'album',
                    'limit' => 10,
                ]);

                if ($response->failed()) {
                    continue;
                }

                $filtered = collect($response->json('albums.items', []))
                    ->filter(function (array $item) use ($artistName): bool {
                        if (($item['album_type'] ?? '') !== 'album') {
                            return false;
                        }
                        if ((int) ($item['total_tracks'] ?? 0) < 6) {
                            return false;
                        }
                        $primary = $item['artists'][0]['name'] ?? '';
                        if (mb_strtolower(trim($primary)) !== mb_strtolower(trim($artistName))) {
                            return false;
                        }
                        $albumName = $item['name'] ?? '';

                        return !preg_match('/\b(live|karaoke|instrumental|commentary|tour|remixes)\b/iu', $albumName);
                    })
                    ->values();

                // Prefer standard editions (<= 22 tracks, no Deluxe/Expanded/Anniversary tag) when available
                $standardEditions = $filtered->filter(fn (array $item): bool =>
                    (int) ($item['total_tracks'] ?? 0) <= 22
                    && !preg_match('/\b(deluxe|expanded|anniversary|super deluxe|collector|box set)\b/iu', (string) ($item['name'] ?? ''))
                )->values();

                $candidates = ($standardEditions->isNotEmpty() ? $standardEditions : $filtered)
                    ->take(5)
                    ->values();

                if ($candidates->isEmpty()) {
                    continue;
                }

                $chosenSummary = $candidates[abs(crc32('album_' . $date . '_' . $attempt)) % $candidates->count()];
                $album = $this->findOrCreateAlbum($chosenSummary['id']);

                if (!$album || empty($album->tracks)) {
                    continue;
                }

                $album->loadMissing('artist');

                return $this->buildDailyChallengePayload($date, $album, $entry['genre']);
            }

            return null;
        });
    }

    /**
     * Build the normalized daily challenge payload and its 7 progressive clues.
     */
    private function buildDailyChallengePayload(string $date, Album $album, string $genre): array
    {
        $artistName = $album->artist?->name ?? 'Artiste inconnu';
        $tracks = collect($album->tracks ?? []);
        $totalTracks = $album->total_tracks ?: $tracks->count();

        // Pick a deterministic track that ideally doesn't share the exact album title
        $normalizedAlbumTitle = $this->normalizeTitleForComparison($album->title);
        $nonEponymousTracks = $tracks->filter(function (array $track) use ($normalizedAlbumTitle): bool {
            $name = trim((string) ($track['name'] ?? ''));

            return $name !== '' && $this->normalizeTitleForComparison($name) !== $normalizedAlbumTitle;
        })->values();

        $trackPool = $nonEponymousTracks->isNotEmpty() ? $nonEponymousTracks : $tracks->values();
        $randomTrackName = 'Piste mystère';
        if ($trackPool->isNotEmpty()) {
            $pickedTrack = $trackPool[abs(crc32('track_' . $date)) % $trackPool->count()];
            // Strip "(feat. ...)" and "- 2011 Remaster" noise from track clue
            $cleanTrack = preg_replace('/\s*[\(\[](feat\.?|ft\.?|with)\s+[^\)\]]+[\)\]]/iu', '', (string) ($pickedTrack['name'] ?? ''));
            $cleanTrack = preg_replace('/\s+-\s+.*(remaster|mono|stereo|version|mix).*$/iu', '', (string) $cleanTrack);
            $randomTrackName = '« ' . trim((string) $cleanTrack) . ' »';
        }

        // Extract featured artists across all tracks (excluding primary artist)
        $featurings = $tracks
            ->flatMap(fn (array $track) => array_map('trim', explode(',', (string) ($track['artists'] ?? ''))))
            ->filter(fn (string $name) => $name !== '' && mb_strtolower($name) !== mb_strtolower($artistName))
            ->unique(fn (string $name) => mb_strtolower($name))
            ->values();

        $featuringClue = $featurings->isNotEmpty()
            ? $featurings[abs(crc32('feat_' . $date)) % $featurings->count()]
            : 'Aucun featuring sur cet album';

        $formatAndLabel = "{$totalTracks} titres" . (!empty($album->label) ? " • {$album->label}" : '');

        return [
            'date' => $date,
            'album_id' => $album->spotify_album_id,
            'title' => $album->title,
            'artist' => $artistName,
            'cover_url' => $album->cover_url,
            'clues' => [
                1 => ['type' => 'text', 'label' => 'Année de sortie', 'value' => $album->release_date?->format('Y') ?? 'Inconnue'],
                2 => ['type' => 'text', 'label' => 'Format & Label', 'value' => $formatAndLabel],
                3 => ['type' => 'text', 'label' => 'Genre', 'value' => $genre],
                4 => ['type' => 'text', 'label' => 'Titre d\'une piste', 'value' => $randomTrackName],
                5 => ['type' => 'text', 'label' => 'Artiste en featuring', 'value' => $featuringClue],
                6 => ['type' => 'text', 'label' => 'Artiste principal', 'value' => $artistName],
                7 => ['type' => 'cover', 'label' => 'Pochette floutée', 'value' => $album->cover_url],
            ],
        ];
    }

    /**
     * Normalize an album title for forgiving comparison (ignores case, accents, edition suffixes, punctuation).
     */
    public function normalizeTitleForComparison(string $title): string
    {
        $clean = mb_strtolower(trim($title));
        // Strip parenthetical/bracketed edition tags like "(Deluxe Edition)", "[Remastered 2011]"
        $clean = (string) preg_replace('/\s*[\(\[][^\)\]]*(deluxe|edition|remaster|anniversary|expanded|version|bonus|explicit|special)[^\)\]]*[\)\]]/iu', '', $clean);
        // Strip trailing "- Remastered..." suffixes
        $clean = (string) preg_replace('/\s+-\s+.*(deluxe|edition|remaster|anniversary|version).*$/iu', '', $clean);
        $transliterated = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $clean);
        if ($transliterated !== false && $transliterated !== '') {
            $clean = $transliterated;
        }
        $clean = (string) preg_replace('/[^a-z0-9]+/', ' ', $clean);

        return trim($clean);
    }

    /**
     * Curated pool of well-known artists across genres to guarantee recognizable daily albums.
     *
     * @return array<int, array{name: string, genre: string}>
     */
    private function popularArtistsPool(): array
    {
        return [
            ['name' => 'Daft Punk', 'genre' => 'Électronique / French Touch'],
            ['name' => 'Justice', 'genre' => 'Électronique / French Touch'],
            ['name' => 'Gorillaz', 'genre' => 'Alternative / Électro-Pop'],
            ['name' => 'Stromae', 'genre' => 'Pop / Électro francophone'],
            ['name' => 'Angèle', 'genre' => 'Pop francophone'],
            ['name' => 'Orelsan', 'genre' => 'Rap francophone'],
            ['name' => 'Damso', 'genre' => 'Rap francophone'],
            ['name' => 'PNL', 'genre' => 'Rap francophone / Cloud Rap'],
            ['name' => 'Nekfeu', 'genre' => 'Rap francophone'],
            ['name' => 'Kendrick Lamar', 'genre' => 'Hip-Hop / Rap'],
            ['name' => 'Travis Scott', 'genre' => 'Hip-Hop / Trap'],
            ['name' => 'Kanye West', 'genre' => 'Hip-Hop / Rap'],
            ['name' => 'Eminem', 'genre' => 'Hip-Hop / Rap'],
            ['name' => 'Drake', 'genre' => 'Hip-Hop / R&B'],
            ['name' => 'Tyler, The Creator', 'genre' => 'Hip-Hop alternatif'],
            ['name' => 'J. Cole', 'genre' => 'Hip-Hop / Rap'],
            ['name' => 'Post Malone', 'genre' => 'Pop-Rap'],
            ['name' => 'Mac Miller', 'genre' => 'Hip-Hop / Rap'],
            ['name' => 'The Weeknd', 'genre' => 'R&B / Synth-Pop'],
            ['name' => 'Dua Lipa', 'genre' => 'Pop / Disco-Pop'],
            ['name' => 'Billie Eilish', 'genre' => 'Alt-Pop'],
            ['name' => 'Taylor Swift', 'genre' => 'Pop'],
            ['name' => 'Bruno Mars', 'genre' => 'Pop / Funk / R&B'],
            ['name' => 'Lady Gaga', 'genre' => 'Pop / Dance-Pop'],
            ['name' => 'Ariana Grande', 'genre' => 'Pop / R&B'],
            ['name' => 'Lana Del Rey', 'genre' => 'Indie Pop / Dream Pop'],
            ['name' => 'Michael Jackson', 'genre' => 'Pop / Funk'],
            ['name' => 'Rihanna', 'genre' => 'Pop / R&B'],
            ['name' => 'Beyoncé', 'genre' => 'R&B / Pop'],
            ['name' => 'Frank Ocean', 'genre' => 'R&B alternatif'],
            ['name' => 'SZA', 'genre' => 'R&B contemporain'],
            ['name' => 'Amy Winehouse', 'genre' => 'Soul / R&B'],
            ['name' => 'Pink Floyd', 'genre' => 'Rock progressif'],
            ['name' => 'Queen', 'genre' => 'Rock'],
            ['name' => 'Nirvana', 'genre' => 'Grunge / Rock alternatif'],
            ['name' => 'Red Hot Chili Peppers', 'genre' => 'Funk Rock / Rock alternatif'],
            ['name' => 'The Beatles', 'genre' => 'Rock / Pop Rock'],
            ['name' => 'Fleetwood Mac', 'genre' => 'Pop Rock'],
            ['name' => 'David Bowie', 'genre' => 'Rock / Glam Rock'],
            ['name' => 'Radiohead', 'genre' => 'Rock alternatif'],
            ['name' => 'Arctic Monkeys', 'genre' => 'Indie Rock'],
            ['name' => 'Tame Impala', 'genre' => 'Rock psychédélique / Indie'],
            ['name' => 'The Strokes', 'genre' => 'Indie Rock'],
            ['name' => 'Coldplay', 'genre' => 'Pop Rock'],
            ['name' => 'Linkin Park', 'genre' => 'Rock alternatif / Nu Metal'],
            ['name' => 'Muse', 'genre' => 'Rock alternatif'],
            ['name' => 'Imagine Dragons', 'genre' => 'Pop Rock'],
            ['name' => 'Metallica', 'genre' => 'Heavy Metal / Thrash Metal'],
            ['name' => 'AC/DC', 'genre' => 'Hard Rock'],
            ['name' => 'System Of A Down', 'genre' => 'Metal alternatif'],
        ];
    }
}
