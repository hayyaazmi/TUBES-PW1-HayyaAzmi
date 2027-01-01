(function () {
    const STORAGE_KEY = 'sys_player_state_v1';
    const LIKE_KEY = 'sys_player_likes_v1';
    const BASE = window.APP_BASE || '';

    const audio = new Audio();
    audio.volume = 0.6;

    let playlist = [];
    let currentIndex = 0;
    let activeCountry = '';
    let isSeeking = false;
    let likedIds = new Set();

    try {
        const savedLikes = JSON.parse(localStorage.getItem(LIKE_KEY) || '[]');
        if (Array.isArray(savedLikes)) likedIds = new Set(savedLikes);
    } catch {}

    function formatTime(sec) {
        if (!Number.isFinite(sec) || sec < 0) return '00:00';
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60);
        return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
    }

    function attachImgFallback(img, fallbackUrl) {
        if (!img) return;
        img.onerror = () => {
            img.onerror = null;
            img.src = fallbackUrl;
        };
    }

    function updatePlayIcon() {
        const btn = document.getElementById('btnPlayPause');
        if (!btn) return;
        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = audio.paused ? 'fa-solid fa-play' : 'fa-solid fa-pause';
        }
        btn.classList.toggle('is-playing', !audio.paused);
    }

    function updateLikeButton() {
        const btn = document.getElementById('btnLikeTrack');
        const track = playlist[currentIndex];
        if (!btn || !track) return;
        const isLiked = likedIds.has(String(track.id));
        btn.classList.toggle('is-liked', isLiked);
        btn.style.color = isLiked ? '#e11d48' : '';
    }

    function saveState() {
        const track = playlist[currentIndex];
        if (!track) return;
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify({
                track,
                playlist,
                currentIndex,
                activeCountry,
                currentTime: audio.currentTime || 0,
                volume: audio.volume,
                isPlaying: !audio.paused,
            }));
        } catch {}
    }

    function loadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch {
            return null;
        }
    }

    function closeQueueDrawer() {
        const drawer = document.getElementById('playerQueueDrawer');
        if (drawer) drawer.classList.remove('is-open');
    }

    function shuffleTracks(items) {
        const arr = Array.isArray(items) ? [...items] : [];
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
    }

    function syncCountryButtons(code) {
        const target = (code || '').toUpperCase();
        document.querySelectorAll('[data-country-code]').forEach((el) => {
            const elCode = (el.getAttribute('data-country-code') || '').toUpperCase();
            const active = Boolean(target) && elCode === target;
            const tab = el.closest('.tab') || el;

            tab.classList.toggle('is-active', active);
            el.classList.toggle('is-active', active);
            el.setAttribute('aria-pressed', active ? 'true' : 'false');

            const forId = tab.getAttribute('for');
            if (forId && active) {
                const input = document.getElementById(forId);
                if (input && input.type === 'radio') input.checked = true;
            }
        });
    }

    async function resetCountry(autoPlay = true) {
        const wasPlaying = !audio.paused;
        activeCountry = '';
        syncCountryButtons('');
        document.querySelectorAll('input[name="world"]').forEach((radio) => {
            radio.checked = false;
        });

        try {
            const saved = loadState();
            if (saved) {
                saved.activeCountry = '';
                localStorage.setItem(STORAGE_KEY, JSON.stringify(saved));
            }
        } catch {}

        await fetchPlaylist('', autoPlay || wasPlaying, true);
        showToast('Pilihan negara direset • Playlist diacak');
    }

    const UNKNOWN_AVATAR_SVG = `
        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4.5 20c0-3.7 3.4-6 7.5-6s7.5 2.3 7.5 6v.5h-15V20z"></path>
        </svg>
    `;

    function setArtistAvatar(avatarEl, track, isUnknownArtist) {
        if (!avatarEl) return;

        let fallbackEl = avatarEl.parentElement?.querySelector('.artist-avatar-fallback');
        if (!fallbackEl && avatarEl.parentElement) {
            fallbackEl = document.createElement('div');
            fallbackEl.className = 'artist-avatar-fallback';
            fallbackEl.innerHTML = UNKNOWN_AVATAR_SVG;
            avatarEl.insertAdjacentElement('afterend', fallbackEl);
        }

        const showFallback = () => {
            avatarEl.style.display = 'none';
            if (fallbackEl) fallbackEl.style.display = 'inline-flex';
        };

        const showImage = (src) => {
            if (fallbackEl) fallbackEl.style.display = 'none';
            avatarEl.style.display = '';
            avatarEl.onerror = showFallback;
            avatarEl.src = src;
        };

        if (isUnknownArtist || !track.foto_artis) {
            showFallback();
            return;
        }

        showImage(`${BASE}img/music/artists/${encodeURIComponent(track.foto_artis)}`);
    }

    function renderTrack(track) {
        if (!track) return;

        const coverEl = document.getElementById('playerCover');
        const titleEl = document.getElementById('playerTitle');
        const subArtistEl = document.getElementById('playerArtistSub');
        const avatarEl = document.getElementById('playerArtistAvatar');
        const artistNameEl = document.getElementById('playerArtistName');
        const artistDescEl = document.getElementById('playerArtistDesc');

        const rawArtist = (track.penyanyi || '').trim();
        const isUnknownArtist = !rawArtist || /^(unknown(\s+artist)?|tidak\s+diketahui|-)$/i.test(rawArtist);
        const artist = isUnknownArtist ? 'Unknown Artist' : rawArtist;

        const desc = (track.deskripsi || '').trim()
            || [track.genre, track.negara].filter(Boolean).join(' • ')
            || '—';

        if (coverEl) {
            attachImgFallback(coverEl, `${BASE}img/cover.png`);
            coverEl.src = track.cover
                ? `${BASE}img/music/covers/${encodeURIComponent(track.cover)}`
                : `${BASE}img/cover.png`;
        }
        if (titleEl) titleEl.textContent = track.judul || 'Untitled';
        if (subArtistEl) subArtistEl.textContent = artist;

        setArtistAvatar(avatarEl, track, isUnknownArtist);

        if (artistNameEl) artistNameEl.textContent = artist;
        if (artistDescEl) artistDescEl.textContent = desc;

        updateLikeButton();
    }

    function playTrackAt(index, seekTime = 0, shouldPlay = true) {
        if (!playlist.length) return;
        currentIndex = (index + playlist.length) % playlist.length;
        const track = playlist[currentIndex];

        renderTrack(track);
        audio.src = `${BASE}audio/music/${encodeURIComponent(track.audio)}`;

        const applySeekAndPlay = () => {
            if (seekTime > 0 && Number.isFinite(audio.duration)) {
                audio.currentTime = Math.min(seekTime, Math.max(0, audio.duration - 0.5));
            } else if (seekTime > 0) {
                audio.currentTime = seekTime;
            }
            if (shouldPlay) {
                audio.play().catch(() => {});
            }
            updatePlayIcon();
            saveState();
        };

        if (audio.readyState >= 1) {
            applySeekAndPlay();
        } else {
            audio.addEventListener('loadedmetadata', applySeekAndPlay, { once: true });
        }
    }

    function replayCurrentTrack() {
        const track = playlist[currentIndex];
        if (!track && !audio.src) return;

        if (track) {
            renderTrack(track);
            const expectedSrc = `${BASE}audio/music/${encodeURIComponent(track.audio)}`;
            if (!audio.src || !decodeURIComponent(audio.src).endsWith(decodeURIComponent(expectedSrc))) {
                audio.src = expectedSrc;
            }
        }

        const restart = () => {
            audio.currentTime = 0;
            audio.play().catch(() => {});
            updatePlayIcon();
            saveState();
        };

        if (audio.readyState >= 1) {
            restart();
        } else {
            audio.addEventListener('loadedmetadata', restart, { once: true });
            audio.load();
        }
    }

    async function fetchPlaylist(negaraKode = '', autoPlay = true, shuffle = false) {
        activeCountry = negaraKode;
        syncCountryButtons(activeCountry);
        const qs = negaraKode ? `?kode=${encodeURIComponent(negaraKode)}` : '';
        try {
            const res = await fetch(`${BASE}api/get-music.php${qs}`);
            if (!res.ok) return;
            const data = await res.json();

            const rawTracks = Array.isArray(data.tracks) ? data.tracks : [];
            playlist = shuffle ? shuffleTracks(rawTracks) : rawTracks;
            currentIndex = 0;

            if (playlist.length) {
                playTrackAt(0, 0, autoPlay);
            }
            saveState();
        } catch (err) {
            console.error('fetchPlaylist error:', err);
        }
    }

    function showToast(msg) {
        let toast = document.getElementById('playerToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'playerToast';
            toast.style.cssText = [
                'position:fixed',
                'right:24px',
                'bottom:24px',
                'background:#173a56',
                'color:#fff',
                'padding:10px 14px',
                'border-radius:10px',
                'font-size:0.84rem',
                'z-index:1000',
                'box-shadow:0 10px 24px rgba(0,0,0,0.25)',
                'opacity:0',
                'transition:opacity 0.2s ease',
                'pointer-events:none'
            ].join(';');
            document.body.appendChild(toast);
        }
        toast.textContent = msg;
        toast.style.opacity = '1';
        clearTimeout(toast._t);
        toast._t = setTimeout(() => {
            toast.style.opacity = '0';
        }, 2000);
    }

    audio.addEventListener('loadedmetadata', () => {
        const timeEl = document.getElementById('playerTime');
        if (timeEl && Number.isFinite(audio.duration)) {
            timeEl.textContent = formatTime(audio.duration);
        }
    });

    audio.addEventListener('timeupdate', () => {
        const timeEl = document.getElementById('playerTime');
        const seekEl = document.getElementById('playerSeek');
        if (timeEl && Number.isFinite(audio.duration) && audio.duration > 0) {
            timeEl.textContent = formatTime(audio.currentTime);
        }
        if (seekEl && !isSeeking && Number.isFinite(audio.duration) && audio.duration > 0) {
            seekEl.value = String((audio.currentTime / audio.duration) * 100);
        }
        saveState();
    });

    audio.addEventListener('play', () => {
        updatePlayIcon();
        saveState();
    });

    audio.addEventListener('pause', () => {
        updatePlayIcon();
        saveState();
    });

    audio.addEventListener('ended', () => {
        playTrackAt(currentIndex + 1, 0, true);
    });

    window.addEventListener('beforeunload', saveState);

    window.addEventListener('DOMContentLoaded', () => {
        const saved = loadState();
        if (saved && typeof saved.volume === 'number') {
            audio.volume = Math.min(1, Math.max(0, saved.volume));
        }

        const volEl = document.getElementById('playerVolume') || document.querySelector('.vol');
        if (volEl) {
            volEl.value = String(Math.round(audio.volume * 100));
            const applyVol = () => {
                audio.volume = Math.min(1, Math.max(0, Number(volEl.value) / 100));
                saveState();
            };
            volEl.addEventListener('input', applyVol);
            volEl.addEventListener('change', applyVol);
        }

        if (saved && saved.track) {
            playlist = Array.isArray(saved.playlist) && saved.playlist.length ? saved.playlist : [saved.track];
            currentIndex = Number.isInteger(saved.currentIndex) ? saved.currentIndex : 0;
            activeCountry = saved.activeCountry || '';
            syncCountryButtons(activeCountry);
            renderTrack(playlist[currentIndex] || saved.track);
            playTrackAt(currentIndex, saved.currentTime || 0, !!saved.isPlaying);
        }

        const seekEl = document.getElementById('playerSeek');
        seekEl?.addEventListener('input', () => {
            isSeeking = true;
        });
        seekEl?.addEventListener('change', () => {
            if (Number.isFinite(audio.duration) && audio.duration > 0) {
                audio.currentTime = (Number(seekEl.value) / 100) * audio.duration;
                saveState();
            }
            isSeeking = false;
        });

        document.getElementById('btnPlayPause')?.addEventListener('click', () => {
            if (!audio.src) {
                fetchPlaylist(activeCountry, true);
                return;
            }
            if (audio.paused) audio.play().catch(() => {});
            else audio.pause();
        });

        document.getElementById('btnNextTrack')?.addEventListener('click', () => {
            if (!playlist.length) fetchPlaylist(activeCountry, true);
            else playTrackAt(currentIndex + 1, 0, true);
        });

        document.getElementById('btnRepeat')?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();
            replayCurrentTrack();
        });

        document.getElementById('btnPrevTrack')?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();
            if (!playlist.length) {
                fetchPlaylist(activeCountry, true);
                return;
            }
            playTrackAt(currentIndex - 1, 0, true);
        });

        document.getElementById('btnResetCountry')?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetCountry(!audio.paused);
        });

        document.getElementById('btnLikeTrack')?.addEventListener('click', () => {
            const track = playlist[currentIndex];
            if (!track) return;
            const key = String(track.id);
            if (likedIds.has(key)) {
                likedIds.delete(key);
                showToast('Dihapus dari favorit');
            } else {
                likedIds.add(key);
                showToast('Ditambahkan ke favorit');
            }
            try {
                localStorage.setItem(LIKE_KEY, JSON.stringify([...likedIds]));
            } catch {}
            updateLikeButton();
        });

        document.getElementById('btnShareTrack')?.addEventListener('click', async () => {
            const track = playlist[currentIndex];
            const shareText = track
                ? `${track.judul} - ${track.penyanyi} (${window.location.href})`
                : window.location.href;
            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(shareText);
                    showToast('Link lagu disalin');
                } else {
                    showToast(shareText);
                }
            } catch {
                showToast('Gagal menyalin link');
            }
        });

        const queueBtn = document.getElementById('btnQueueTrack');
        queueBtn?.addEventListener('click', (e) => {
            e.stopPropagation();

            let drawer = document.getElementById('playerQueueDrawer');
            if (!drawer) {
                drawer = document.createElement('div');
                drawer.id = 'playerQueueDrawer';
                drawer.className = 'player-queue-drawer';
                document.body.appendChild(drawer);
            }

            if (drawer.classList.contains('is-open')) {
                closeQueueDrawer();
                return;
            }

            if (!playlist.length) {
                drawer.innerHTML = '<div class="pq-empty">Playlist kosong. Klik Play atau pilih negara.</div>';
            } else {
                const labelNegara = activeCountry || 'ALL';
                drawer.innerHTML = `
                    <div class="pq-header">
                        <span>Queue · ${labelNegara}</span>
                        <span>${playlist.length} tracks</span>
                    </div>
                    ${playlist.map((item, idx) => `
                        <button type="button" class="pq-item ${idx === currentIndex ? 'is-active' : ''}" data-idx="${idx}">
                            <span class="pq-num">${idx === currentIndex ? '<i class="fa-solid fa-volume-high"></i>' : idx + 1}</span>
                            <span class="pq-meta">
                                <span class="pq-title">${item.judul || 'Untitled'}</span>
                                <span class="pq-artist">${item.penyanyi || 'Unknown'}</span>
                            </span>
                        </button>
                    `).join('')}
                `;

                drawer.querySelectorAll('.pq-item').forEach((btn) => {
                    btn.addEventListener('click', (ev) => {
                        ev.stopPropagation();
                        const idx = Number(btn.dataset.idx);
                        playTrackAt(idx, 0, true);
                        closeQueueDrawer();
                    });
                });
            }

            drawer.classList.add('is-open');
        });

        document.addEventListener('click', (e) => {
            const drawer = document.getElementById('playerQueueDrawer');
            if (!drawer || !drawer.classList.contains('is-open')) return;
            if (drawer.contains(e.target) || queueBtn?.contains(e.target)) return;
            closeQueueDrawer();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeQueueDrawer();
        });

        document.querySelectorAll('[data-country-code]').forEach((el) => {
            el.addEventListener('click', () => {
                const code = el.getAttribute('data-country-code') || '';
                syncCountryButtons(code);
                fetchPlaylist(code, true);
            });
        });
    });

    window.SysPlayer = { fetchPlaylist, playTrackAt, replayCurrentTrack, syncCountryButtons, resetCountry, audio };
})();