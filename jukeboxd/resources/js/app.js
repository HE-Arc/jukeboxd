document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        const syncThemeAria = (isDark) => {
            themeToggle.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            themeToggle.setAttribute('aria-label', isDark ? 'Activer le mode clair' : 'Activer le mode sombre');
        };
        syncThemeAria(document.documentElement.classList.contains('dark'));

        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncThemeAria(isDark);
        });
    }

    const input = document.getElementById('search-input');
    const popover = document.getElementById('search-popover');
    const results = document.getElementById('search-results');
    const form = document.getElementById('search-form');

    if (!input || !popover || !results || !form) return;

    const setPopoverOpen = (open) => {
        popover.classList.toggle('hidden', !open);
        input.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    let debounceTimer = null;
    let abortController = null;

    const escapeHtml = (str) => {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    };

    const search = async (query) => {
        const trimmed = query.trim();
        if (trimmed.length < 2) {
            setPopoverOpen(false);
            results.innerHTML = '';
            return;
        }

        // Cancel previous request if still flying
        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        try {
            const res = await fetch(`/search/live?q=${encodeURIComponent(trimmed)}`, {
                signal: abortController.signal,
                headers: { 'Accept': 'application/json' }
            });

            if (!res.ok) throw new Error('Search failed');

            const albums = await res.json();

            if (!albums || albums.length === 0) {
                results.innerHTML = `
                    <div class="p-4 text-center text-xs text-muted">
                        Aucun résultat
                    </div>
                `;
                setPopoverOpen(true);
                return;
            }

            results.innerHTML = albums.map(album => {
                const albumUrl = `/albums/${encodeURIComponent(album.id)}`;
                const cover = album.cover_url
                    ? `<a href="${albumUrl}" class="shrink-0"><img src="${escapeHtml(album.cover_url)}" alt="${escapeHtml(album.title)}" class="w-10 h-10 rounded-md object-cover bg-subtle" /></a>`
                    : `<a href="${albumUrl}" class="w-10 h-10 rounded-md bg-elevated flex items-center justify-center text-[10px] text-muted font-medium shrink-0">♫</a>`;

                const meta = [album.artist, album.year].filter(Boolean).join(' • ');
                const isListened = Boolean(album.is_listened);
                const isFavorite = Boolean(album.is_favorite);
                const rating = Number(album.rating || 0);
                const ratingWidth = (rating / 5) * 100;
                const stateClasses = isListened ? 'text-accent bg-accent-soft' : 'text-faint';
                const favClasses = isFavorite ? 'text-accent bg-accent-soft' : 'text-faint';

                return `
                    <div class="p-2.5 text-left select-none">
                        <div class="flex items-center gap-3">
                            ${cover}
                            <div class="min-w-0 flex-1">
                                <a href="${albumUrl}" class="block text-xs font-semibold text-ink hover:underline truncate">
                                    ${escapeHtml(album.title)}
                                </a>
                                <div class="text-[11px] text-muted truncate mt-0.5">
                                    ${escapeHtml(meta)}
                                </div>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" 
                                        title="Ajouter aux favoris"
                                        aria-label="Ajouter ${escapeHtml(album.title)} aux favoris"
                                        aria-pressed="${isFavorite ? 'true' : 'false'}"
                                        data-album-id="${escapeHtml(album.id)}"
                                        data-favorite="${isFavorite ? 'true' : 'false'}"
                                        class="favorite-btn p-1.5 rounded-full ${favClasses} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9.653 16.915l-.005-.003-.019-.01a20.759 20.759 0 01-1.162-.682 22.045 22.045 0 01-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 018-2.828A4.5 4.5 0 0118 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 01-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 01-.69.001l-.002-.001z" />
                                    </svg>
                                </button>
                                <button type="button" 
                                        title="Marquer comme écouté"
                                        aria-label="Marquer ${escapeHtml(album.title)} comme écouté"
                                        aria-pressed="${isListened ? 'true' : 'false'}"
                                        data-album-id="${escapeHtml(album.id)}"
                                        data-listened="${isListened ? 'true' : 'false'}"
                                        class="listened-btn p-1.5 rounded-full ${stateClasses} hover:text-ink hover:bg-subtle transition-all cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="w-5 h-5 pointer-events-none" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div data-rating-wrapper="${escapeHtml(album.id)}" class="${isListened ? '' : 'hidden'} pl-13">
                            <div class="relative inline-block w-fit text-xl leading-none select-none mt-1 text-accent font-mono tracking-wider rounded-sm focus-within:ring-2 focus-within:ring-accent focus-within:ring-offset-2 focus-within:ring-offset-surface" data-star-rating="${escapeHtml(album.id)}">
                                <span aria-hidden="true">☆☆☆☆☆</span>
                                <span aria-hidden="true" class="star-fill absolute top-0 left-0 overflow-hidden pointer-events-none whitespace-nowrap" style="width: ${ratingWidth}%">★★★★★</span>
                                <input type="range" min="0" max="5" step="0.5" value="${rating}"
                                       name="rating"
                                       aria-label="Noter ${escapeHtml(album.title)} sur 5 étoiles"
                                       aria-valuetext="${rating} sur 5"
                                       data-rate-album-id="${escapeHtml(album.id)}"
                                       oninput="this.previousElementSibling.style.width = (this.value * 20) + '%'; this.setAttribute('aria-valuetext', this.value + ' sur 5')"
                                       class="star-rating-input absolute inset-0 w-full h-full opacity-0 cursor-pointer appearance-none m-0 p-0 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-0 [&::-webkit-slider-thumb]:h-0 [&::-moz-range-thumb]:w-0 [&::-moz-range-thumb]:h-0 [&::-moz-range-thumb]:border-0">
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            setPopoverOpen(true);

        } catch (err) {
            if (err.name !== 'AbortError') {
                setPopoverOpen(false);
            }
        }
    };

    // Live typing with debounce
    input.addEventListener('input', (e) => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            search(e.target.value);
        }, 250);
    });

    // Re-open on focus if query >= 2 chars
    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2 && results.innerHTML.trim() !== '') {
            setPopoverOpen(true);
        }
    });

    const applyRatingValue = (albumId, ratingValue) => {
        document.querySelectorAll(`[data-star-rating="${CSS.escape(albumId)}"]`).forEach((widget) => {
            const fill = widget.querySelector('.star-fill');
            const range = widget.querySelector('.star-rating-input');
            if (fill) fill.style.width = `${(ratingValue / 5) * 100}%`;
            if (range) {
                range.value = ratingValue;
                range.setAttribute('aria-valuetext', `${ratingValue} sur 5`);
            }
        });
    };

    const applyFavoriteState = (albumId, favorite) => {
        document.querySelectorAll(`.favorite-btn[data-album-id="${CSS.escape(albumId)}"]`).forEach((btn) => {
            btn.dataset.favorite = favorite ? 'true' : 'false';
            btn.setAttribute('aria-pressed', favorite ? 'true' : 'false');
            btn.classList.toggle('text-faint', !favorite);
            btn.classList.toggle('text-accent', favorite);
            btn.classList.toggle('bg-accent-soft', favorite);
        });
    };

    const applyListenedState = (albumId, listened) => {
        document.querySelectorAll(`.listened-btn[data-album-id="${CSS.escape(albumId)}"]`).forEach((btn) => {
            btn.dataset.listened = listened ? 'true' : 'false';
            btn.setAttribute('aria-pressed', listened ? 'true' : 'false');
            btn.classList.toggle('text-faint', !listened);
            btn.classList.toggle('text-accent', listened);
            btn.classList.toggle('bg-accent-soft', listened);
        });

        document.querySelectorAll(`[data-rating-wrapper="${CSS.escape(albumId)}"]`).forEach((wrapper) => {
            wrapper.classList.toggle('hidden', !listened);
        });

        if (!listened) {
            applyRatingValue(albumId, 0);
            applyFavoriteState(albumId, false);
        }
    };

    const refreshProfileSection = async () => {
        const listenedSection = document.getElementById('profile-listened-section');
        const favoritesSection = document.getElementById('profile-favorites-section');
        if (!listenedSection && !favoritesSection) return;

        try {
            const res = await fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) return;

            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');

            if (listenedSection) {
                const updatedListened = doc.getElementById('profile-listened-section');
                if (updatedListened) listenedSection.innerHTML = updatedListened.innerHTML;
            }
            if (favoritesSection) {
                const updatedFavorites = doc.getElementById('profile-favorites-section');
                if (updatedFavorites) favoritesSection.innerHTML = updatedFavorites.innerHTML;
            }
        } catch {
            // Ignore background refresh error
        }
    };

    // Global change listener: handles star rating updates via AJAX without page reload
    document.addEventListener('change', async (e) => {
        const ratingInput = e.target.closest('.star-rating-input');
        if (!ratingInput) return;

        const albumId = ratingInput.dataset.rateAlbumId;
        if (!albumId) return;

        const ratingValue = parseFloat(ratingInput.value);
        applyRatingValue(albumId, ratingValue);

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const res = await fetch(`/albums/${encodeURIComponent(albumId)}/rate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ rating: ratingValue }),
            });

            if (res.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (res.ok && !ratingInput.closest('#profile-listened-section')) {
                await refreshProfileSection();
            }
        } catch {
            // Ignore transient network error
        }
    });

    // Close search popover on Escape key (WCAG 1.4.13)
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !popover.classList.contains('hidden')) {
            const wasInsidePopover = popover.contains(document.activeElement);
            setPopoverOpen(false);
            if (wasInsidePopover) {
                input.focus();
            }
        }
    });

    // Global click listener: handles favorite toggle, listened toggle, and popover click-outside
    document.addEventListener('click', async (e) => {
        const favoriteBtn = e.target.closest('.favorite-btn');
        if (favoriteBtn) {
            e.preventDefault();
            e.stopPropagation();

            const albumId = favoriteBtn.dataset.albumId;
            if (!albumId || favoriteBtn.dataset.loading === 'true') return;

            const previousFav = favoriteBtn.dataset.favorite === 'true';
            favoriteBtn.dataset.loading = 'true';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const res = await fetch(`/albums/${encodeURIComponent(albumId)}/favorite`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });

                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                const data = await res.json();

                if (!res.ok) {
                    if (data.error) alert(data.error);
                    return;
                }

                applyFavoriteState(albumId, Boolean(data.favorite));
                if (data.listened) {
                    applyListenedState(albumId, true);
                }
                await refreshProfileSection();
            } catch {
                applyFavoriteState(albumId, previousFav);
            } finally {
                delete favoriteBtn.dataset.loading;
            }
            return;
        }
        const listenedBtn = e.target.closest('.listened-btn');
        if (listenedBtn) {
            e.preventDefault();
            e.stopPropagation();

            const albumId = listenedBtn.dataset.albumId;
            if (!albumId || listenedBtn.dataset.loading === 'true') return;

            const previousState = listenedBtn.dataset.listened === 'true';
            const nextState = !previousState;

            // Optimistic UI update
            listenedBtn.dataset.loading = 'true';
            applyListenedState(albumId, nextState);

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const res = await fetch(`/albums/${encodeURIComponent(albumId)}/listened`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });

                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                if (!res.ok) throw new Error('Failed to toggle listened');

                const data = await res.json();
                applyListenedState(albumId, Boolean(data.listened));
                await refreshProfileSection();
            } catch {
                // Rollback on failure
                applyListenedState(albumId, previousState);
            } finally {
                delete listenedBtn.dataset.loading;
            }
            return;
        }

        if (!form.contains(e.target)) {
            setPopoverOpen(false);
        }
    });

    // Autocomplétion du jeu quotidien (Album du jour)
    const gameInput = document.getElementById('game-guess-input');
    const gameAlbumId = document.getElementById('game-album-id');
    const gameSuggestions = document.getElementById('game-suggestions');
    const gameWrap = document.getElementById('game-autocomplete-wrap');

    if (gameInput && gameAlbumId && gameSuggestions && gameWrap) {
        let gameTimer = null;
        let gameAbort = null;

        const setGameSuggestionsOpen = (open) => {
            gameSuggestions.classList.toggle('hidden', !open);
            gameInput.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        gameInput.addEventListener('input', (e) => {
            gameAlbumId.value = '';
            const q = e.target.value.trim();

            clearTimeout(gameTimer);
            if (q.length < 2) {
                setGameSuggestionsOpen(false);
                gameSuggestions.innerHTML = '';
                return;
            }

            gameTimer = setTimeout(async () => {
                if (gameAbort) gameAbort.abort();
                gameAbort = new AbortController();

                try {
                    const res = await fetch(`/search/live?q=${encodeURIComponent(q)}`, {
                        signal: gameAbort.signal,
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) throw new Error('Search failed');

                    const albums = await res.json();
                    if (!Array.isArray(albums) || albums.length === 0) {
                        setGameSuggestionsOpen(false);
                        return;
                    }

                    gameSuggestions.innerHTML = albums.map((album) => `
                        <button type="button"
                                role="option"
                                data-suggest-id="${escapeHtml(album.id)}"
                                data-suggest-title="${escapeHtml(album.title)}"
                                class="w-full px-3.5 py-2.5 text-left hover:bg-subtle transition-colors cursor-pointer block">
                            <span class="block text-xs font-semibold text-ink truncate">${escapeHtml(album.title)}</span>
                            <span class="block text-[11px] text-muted truncate">${escapeHtml(album.artist || '')}</span>
                        </button>
                    `).join('');

                    setGameSuggestionsOpen(true);
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        setGameSuggestionsOpen(false);
                    }
                }
            }, 250);
        });

        gameSuggestions.addEventListener('click', (e) => {
            const option = e.target.closest('[data-suggest-title]');
            if (!option) return;

            gameInput.value = option.dataset.suggestTitle || '';
            gameAlbumId.value = option.dataset.suggestId || '';
            setGameSuggestionsOpen(false);
            gameInput.focus();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !gameSuggestions.classList.contains('hidden')) {
                setGameSuggestionsOpen(false);
                gameInput.focus();
            }
        });

        document.addEventListener('click', (e) => {
            if (!gameWrap.contains(e.target)) {
                setGameSuggestionsOpen(false);
            }
        });
    }
});
