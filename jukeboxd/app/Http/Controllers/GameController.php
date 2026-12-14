<?php

namespace App\Http\Controllers;

use App\Services\SpotifyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    private const MAX_ATTEMPTS = 7;

    public function __construct(
        protected SpotifyService $spotify
    ) {}

    /**
     * Display today's album guessing game.
     */
    public function show(Request $request): View
    {
        $date = now()->toDateString();
        $challenge = $this->spotify->getDailyChallenge($date);
        $state = $this->getSessionState($request, $date);

        $attemptsCount = count($state['guesses']);
        $status = $state['status'];

        $unlockedCount = $status === 'playing'
            ? min(self::MAX_ATTEMPTS, $attemptsCount + 1)
            : self::MAX_ATTEMPTS;

        $visibleClues = $challenge
            ? array_slice($challenge['clues'], 0, $unlockedCount, true)
            : [];

        return view('game.index', [
            'challenge' => $challenge,
            'status' => $status,
            'guesses' => $state['guesses'],
            'visibleClues' => $visibleClues,
            'unlockedCount' => $unlockedCount,
            'maxAttempts' => self::MAX_ATTEMPTS,
            'remainingAttempts' => max(0, self::MAX_ATTEMPTS - $attemptsCount),
        ]);
    }

    /**
     * Submit an album guess (or skip to unlock the next clue).
     */
    public function guess(Request $request): RedirectResponse
    {
        $date = now()->toDateString();
        $challenge = $this->spotify->getDailyChallenge($date);

        if (!$challenge) {
            return redirect()->route('game.show');
        }

        $state = $this->getSessionState($request, $date);

        if ($state['status'] !== 'playing') {
            return redirect()->route('game.show');
        }

        $isSkip = $request->input('action') === 'skip';

        if ($isSkip) {
            $state['guesses'][] = [
                'label' => 'Indice suivant demandé',
                'skipped' => true,
            ];

            if (count($state['guesses']) >= self::MAX_ATTEMPTS) {
                $state['status'] = 'lost';
            }

            $this->saveSessionState($request, $date, $state);

            return redirect()->route('game.show');
        }

        $guessText = trim((string) $request->input('guess', ''));
        $guessedAlbumId = trim((string) $request->input('album_id', ''));

        if ($guessText === '') {
            return redirect()->route('game.show')->with('info', 'Veuillez saisir le nom d\'un album.');
        }

        $normalizedGuess = $this->spotify->normalizeTitleForComparison($guessText);
        $normalizedTarget = $this->spotify->normalizeTitleForComparison($challenge['title']);

        // Prevent burning an attempt on an already submitted guess
        foreach ($state['guesses'] as $previous) {
            if (empty($previous['skipped']) && $this->spotify->normalizeTitleForComparison($previous['label']) === $normalizedGuess) {
                return redirect()->route('game.show')->with('info', 'Vous avez déjà proposé cet album.');
            }
        }

        $isCorrect = ($guessedAlbumId !== '' && $guessedAlbumId === $challenge['album_id'])
            || ($normalizedGuess !== '' && $normalizedGuess === $normalizedTarget);

        $state['guesses'][] = [
            'label' => $guessText,
            'correct' => $isCorrect,
        ];

        if ($isCorrect) {
            $state['status'] = 'won';
        } elseif (count($state['guesses']) >= self::MAX_ATTEMPTS) {
            $state['status'] = 'lost';
        }

        $this->saveSessionState($request, $date, $state);

        return redirect()->route('game.show');
    }

    /**
     * Retrieve today's game state from the user session.
     *
     * @return array{status: string, guesses: array<int, array<string, mixed>>}
     */
    private function getSessionState(Request $request, string $date): array
    {
        return $request->session()->get("daily_game_{$date}", [
            'status' => 'playing',
            'guesses' => [],
        ]);
    }

    /**
     * Persist today's game state in the user session.
     */
    private function saveSessionState(Request $request, string $date, array $state): void
    {
        $request->session()->put("daily_game_{$date}", $state);
    }
}
