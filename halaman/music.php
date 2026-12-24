<?php
require_once __DIR__ . '/../model/Musik.php';

$currentPage = basename($_SERVER['PHP_SELF']);
function navActive(string $file): string {
    global $currentPage;
    return $currentPage === $file ? ' class="is-active" aria-current="page"' : '';
}

$negaraList = [
    'United Kingdom',
    'United States',
    'Japan',
    'South Korea',
    'Philippines',
    'India',
    'Indonesia',
    'Italy',
    'Russia',
];

$negaraDipilih = in_array($_GET['negara'] ?? '', $negaraList, true) ? $_GET['negara'] : '';

$musikModel = new Musik();
$tracks     = $musikModel->getPublished($negaraDipilih ?: null);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music — Snap Your Sounds</title>
    <link rel="stylesheet" href="../css/style-index.css?v=4">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        html,
        body {
            background-color: #e5f1fb !important;
            min-height: 100%;
        }

        .site-header {
            padding-bottom: 4px;
        }

        .navbar {
            margin-bottom: 20px;
        }

        .music-catalog-wrap {
            max-width: 1220px;
            margin: 10px auto 48px;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
            color: #203c54;
        }

        .music-shell-box {
            background: #eef6fd;
            border: 1px solid #c9dff4;
            border-radius: 24px;
            padding: 18px;
            box-shadow: 0 12px 30px rgba(36, 76, 107, 0.08);
        }

        .music-toolbar-box {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            background: #ffffff;
            border: 1px solid #c9dff4;
            border-radius: 20px;
            padding: 18px 22px;
            margin-bottom: 22px;
        }

        .music-brand-row {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .music-brand-badge {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #244c6b;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .music-catalog-head h1 {
            margin: 0 0 2px;
            font-size: 1.45rem;
            font-weight: 700;
            color: #203c54;
        }

        .music-catalog-head p {
            margin: 0;
            color: #4f6d88;
            font-size: 0.88rem;
        }

        .music-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding: 14px 18px;
            background: #ffffff;
            border: 1px solid #c9dff4;
            border-radius: 18px;
            margin-bottom: 24px;
        }

        .music-filter-pill {
            display: inline-flex;
            align-items: center;
            padding: 7px 15px;
            border-radius: 999px;
            border: 1px solid #c9dff4;
            background: #f9fcff;
            color: #244c6b;
            font-size: 0.84rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .music-filter-pill:hover,
        .music-filter-pill.is-active {
            background: #244c6b;
            border-color: #244c6b;
            color: #ffffff;
            text-decoration: none;
        }

        .music-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }

        .music-card {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border: 1px solid #c9dff4;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 24px rgba(36, 76, 107, 0.06);
        }

        .music-cover-box {
            width: 100%;
            aspect-ratio: 16 / 10;
            background: #e5f1fb;
            overflow: hidden;
        }

        .music-cover-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .music-cover-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #3b74a1;
            font-size: 2.2rem;
        }

        .music-card-body {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 20px;
            flex: 1;
        }

        .music-meta-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .music-country-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            background: #d8e9f8;
            color: #244c6b;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .music-genre-text {
            font-size: 0.8rem;
            color: #4f6d88;
        }

        .music-card-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: #203c54;
        }

        .music-artist-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .music-artist-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 1.5px solid #c9dff4;
            background: #e5f1fb;
            flex-shrink: 0;
        }

        .music-artist-avatar-fallback {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #d8e9f8;
            color: #244c6b;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .music-artist-info {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .music-artist-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #203c54;
        }

        .music-year {
            font-size: 0.8rem;
            color: #4f6d88;
        }

        .music-desc {
            margin: 0;
            font-size: 0.88rem;
            line-height: 1.6;
            color: #4f6d88;
        }

        .music-audio-wrap {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 14px;
            background: #eef6fd;
            border: 1px solid #c9dff4;
        }

        .audio-play-btn {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 50%;
            background: #244c6b;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.2s ease;
        }

        .audio-play-btn:hover {
            background: #19374f;
        }

        .audio-progress {
            position: relative;
            flex: 1;
            height: 6px;
            border-radius: 999px;
            background: #d8e9f8;
            cursor: pointer;
            overflow: hidden;
        }

        .audio-progress-fill {
            width: 0%;
            height: 100%;
            background: #244c6b;
            transition: width 0.1s linear;
        }

        .audio-time {
            font-size: 0.78rem;
            font-weight: 600;
            color: #244c6b;
            min-width: 36px;
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .music-empty {
            padding: 48px 24px;
            text-align: center;
            background: #ffffff;
            border: 1px solid #c9dff4;
            border-radius: 20px;
            color: #4f6d88;
        }

        @media (max-width: 640px) {
            .music-shell-box {
                padding: 16px;
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- navigasi bar -->
    <header class="site-header">
        <div class="navbar">
            <div class="logo">Snap Your Sounds</div>
            <nav>
                <ul>
                    <li><a href="../index.php"<?= navActive('index.php') ?>>home</a></li>
                    <li><a href="music.php"<?= navActive('music.php') ?>>music</a></li>
                    <li><a href="photobooth.php"<?= navActive('photobooth.php') ?>>photobooth</a></li>
                    <li><a href="frame.php"<?= navActive('frame.php') ?>>frame</a></li>
                    <li><a href="contact.php"<?= navActive('contact.php') ?>>contact</a></li>
                    <li><a href="about.php"<?= navActive('about.php') ?>>about</a></li>
                </ul>
            </nav>
            <div class="nav-icon">
                <a href="../admin/login.php" class="btn-login">
                    <i class="fa-solid fa-user-lock"></i> Login
                </a>
            </div>
        </div>
    </header>

    <main class="music-catalog-wrap">
        <section class="music-shell-box" aria-label="Katalog Musik">
            <div class="music-toolbar-box">
                <div class="music-brand-row">
                    <span class="music-brand-badge"><i class="fa-solid fa-compact-disc"></i></span>
                    <div class="music-catalog-head">
                        <h1>Music Archive</h1>
                        <p>
                            <?php if ($negaraDipilih !== ''): ?>
                                Menampilkan lagu yang dipublikasikan dari <strong><?= htmlspecialchars($negaraDipilih); ?></strong>.
                            <?php else: ?>
                                Jelajahi lagu, cover album, foto artis, dan audio asli dari berbagai negara.
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="music-filter-bar" aria-label="Filter negara">
                <a href="music.php" class="music-filter-pill<?= $negaraDipilih === '' ? ' is-active' : ''; ?>">
                    Semua Negara
                </a>
                <?php foreach ($negaraList as $ngr): ?>
                    <a href="music.php?negara=<?= urlencode($ngr); ?>"
                       class="music-filter-pill<?= $negaraDipilih === $ngr ? ' is-active' : ''; ?>">
                        <?= htmlspecialchars($ngr); ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($tracks)): ?>
                <div class="music-empty">
                    <i class="fa-solid fa-compact-disc fa-2x mb-2"></i>
                    <p>Belum ada musik yang diposting untuk negara ini.</p>
                </div>
            <?php else: ?>
                <div class="music-grid">
                    <?php foreach ($tracks as $track): ?>
                        <?php
                            $coverFile  = basename(trim((string) ($track['cover'] ?? '')));
                            $artistFile = basename(trim((string) ($track['foto_artis'] ?? '')));
                            $audioFile  = basename(trim((string) ($track['audio'] ?? '')));
                            $negaraText = trim((string) ($track['negara'] ?? 'Indonesia'));

                            $coverDisk  = __DIR__ . '/../img/music/covers/' . $coverFile;
                            $artistDisk = __DIR__ . '/../img/music/artists/' . $artistFile;
                            $audioDisk  = __DIR__ . '/../audio/music/' . $audioFile;

                            $hasCover  = $coverFile !== '' && is_file($coverDisk);
                            $hasArtist = $artistFile !== '' && is_file($artistDisk);
                            $hasAudio  = $audioFile !== '' && is_file($audioDisk);

                            $coverPath  = '../img/music/covers/' . rawurlencode($coverFile);
                            $artistPath = '../img/music/artists/' . rawurlencode($artistFile);
                            $audioPath  = '../audio/music/' . rawurlencode($audioFile);
                        ?>
                        <article class="music-card">
                            <div class="music-cover-box">
                                <?php if ($hasCover): ?>
                                    <img src="<?= htmlspecialchars($coverPath); ?>" alt="Cover <?= htmlspecialchars($track['judul']); ?>">
                                <?php else: ?>
                                    <div class="music-cover-placeholder">
                                        <i class="fa-solid fa-music"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="music-card-body">
                                <div class="music-meta-top">
                                    <span class="music-country-badge">
                                        <i class="fa-solid fa-globe"></i> <?= htmlspecialchars($negaraText); ?>
                                    </span>
                                    <?php if (!empty($track['genre'])): ?>
                                        <span class="music-genre-text"><?= htmlspecialchars($track['genre']); ?></span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="music-card-title"><?= htmlspecialchars($track['judul']); ?></h2>

                                <div class="music-artist-row">
                                    <?php if ($hasArtist): ?>
                                        <img class="music-artist-avatar" src="<?= htmlspecialchars($artistPath); ?>" alt="Foto <?= htmlspecialchars($track['penyanyi']); ?>">
                                    <?php else: ?>
                                        <span class="music-artist-avatar-fallback">
                                            <i class="fa-solid fa-user"></i>
                                        </span>
                                    <?php endif; ?>

                                    <div class="music-artist-info">
                                        <span class="music-artist-name"><?= htmlspecialchars($track['penyanyi']); ?></span>
                                        <span class="music-year"><?= (int) $track['tahun_rilis']; ?></span>
                                    </div>
                                </div>

                                <?php if (!empty($track['deskripsi'])): ?>
                                    <p class="music-desc"><?= nl2br(htmlspecialchars($track['deskripsi'])); ?></p>
                                <?php endif; ?>

                                <?php if ($hasAudio): ?>
                                    <div class="music-audio-wrap" data-audio-player>
                                        <audio preload="none" src="<?= htmlspecialchars($audioPath); ?>"></audio>
                                        <button type="button" class="audio-play-btn" aria-label="Play atau Pause">
                                            <i class="fa-solid fa-play"></i>
                                        </button>
                                        <div class="audio-progress" role="slider" aria-label="Seek audio">
                                            <div class="audio-progress-fill"></div>
                                        </div>
                                        <span class="audio-time">0:00</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-audio-player]').forEach((wrap) => {
            const audio = wrap.querySelector('audio');
            const btn = wrap.querySelector('.audio-play-btn');
            const icon = btn.querySelector('i');
            const bar = wrap.querySelector('.audio-progress');
            const fill = wrap.querySelector('.audio-progress-fill');
            const timeEl = wrap.querySelector('.audio-time');

            const fmt = (sec) => {
                if (!Number.isFinite(sec)) return '0:00';
                const m = Math.floor(sec / 60);
                const s = Math.floor(sec % 60);
                return `${m}:${String(s).padStart(2, '0')}`;
            };

            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-audio-player] audio').forEach((other) => {
                    if (other !== audio) {
                        other.pause();
                        const otherIcon = other.closest('[data-audio-player]')?.querySelector('.audio-play-btn i');
                        if (otherIcon) otherIcon.className = 'fa-solid fa-play';
                    }
                });

                if (audio.paused) {
                    audio.play();
                    icon.className = 'fa-solid fa-pause';
                } else {
                    audio.pause();
                    icon.className = 'fa-solid fa-play';
                }
            });

            audio.addEventListener('timeupdate', () => {
                if (!audio.duration) return;
                fill.style.width = `${(audio.currentTime / audio.duration) * 100}%`;
                timeEl.textContent = fmt(audio.currentTime);
            });

            audio.addEventListener('ended', () => {
                icon.className = 'fa-solid fa-play';
                fill.style.width = '0%';
                timeEl.textContent = '0:00';
            });

            bar.addEventListener('click', (e) => {
                if (!audio.duration) return;
                const rect = bar.getBoundingClientRect();
                const ratio = Math.min(Math.max((e.clientX - rect.left) / rect.width, 0), 1);
                audio.currentTime = ratio * audio.duration;
            });
        });
    </script>
</body>
</html>