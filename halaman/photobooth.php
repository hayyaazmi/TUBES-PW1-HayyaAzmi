<?php
$themes = [
    'United Kingdom' => ['kode' => 'GBR', 'border' => '#1d4ed8', 'bg' => '#eef5fc', 'filter' => 'contrast(1.06) saturate(0.95)', 'tag' => 'London Studio & Frame'],
    'United States'  => ['kode' => 'USA', 'border' => '#244c6b', 'bg' => '#f2f7fc', 'filter' => 'contrast(1.08) saturate(1.1)', 'tag' => 'Classic Retro Booth'],
    'Japan'          => ['kode' => 'JPN', 'border' => '#c83e4d', 'bg' => '#fff5f6', 'filter' => 'brightness(1.04) saturate(1.12)', 'tag' => 'Tokyo Film & Soft Border'],
    'South Korea'    => ['kode' => 'KOR', 'border' => '#3b82f6', 'bg' => '#f3f8ff', 'filter' => 'brightness(1.05) contrast(1.02)', 'tag' => 'Seoul 4-Cut Clean'],
    'China'          => ['kode' => 'CHN', 'border' => '#b91c1c', 'bg' => '#fff4f4', 'filter' => 'contrast(1.08) saturate(1.18)', 'tag' => 'Lantern Editorial Frame'],
    'Philippines'    => ['kode' => 'PHL', 'border' => '#0284c7', 'bg' => '#f0f9ff', 'filter' => 'contrast(1.05) sepia(0.16)', 'tag' => 'Tropical Sun Frame'],
    'Indonesia'      => ['kode' => 'IDN', 'border' => '#b45309', 'bg' => '#fdf8f2', 'filter' => 'contrast(1.05) sepia(0.12)', 'tag' => 'Nusantara Warm Frame'],
    'India'          => ['kode' => 'IND', 'border' => '#d97706', 'bg' => '#fffbeb', 'filter' => 'saturate(1.22) contrast(1.05)', 'tag' => 'Golden Spice Frame'],
    'Italy'          => ['kode' => 'ITA', 'border' => '#15803d', 'bg' => '#f2fbf5', 'filter' => 'sepia(0.18) contrast(1.05)', 'tag' => 'Amalfi Postcard Frame'],
    'Russia'         => ['kode' => 'RUS', 'border' => '#334155', 'bg' => '#f1f5f9', 'filter' => 'grayscale(0.35) contrast(1.1)', 'tag' => 'Winter Slate Frame'],
];

$temaRaw = trim($_GET['tema'] ?? '');
$temaAktif = array_key_exists($temaRaw, $themes) ? $temaRaw : 'Indonesia';
$meta = $themes[$temaAktif];

$currentPage = basename($_SERVER['PHP_SELF']);
function navActive(string $file): string {
    global $currentPage;
    return $currentPage === $file ? ' class="is-active" aria-current="page"' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>photobooth — <?= htmlspecialchars($temaAktif) ?></title>
    <link rel="stylesheet" href="../css/style-index.css?v=3">

    <!-- poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Pixelify+Sans:wght@400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html,
        body {
            background-color: #e5f1fb;
        }

        main.pb-wrap {
            width: auto;
            max-width: none;
            margin: 18px 50px 48px;
            padding: 24px;
            background: linear-gradient(180deg, #f3f9fe 0%, #dcecfb 60%, #cfe4f7 100%);
            border: 1.5px solid rgba(36, 76, 107, 0.22);
            border-radius: 24px;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.85),
                0 14px 32px rgba(36, 76, 107, 0.14);
        }

        @media (max-width: 900px) {
            main.pb-wrap {
                margin: 14px 16px 36px;
                padding: 16px;
            }
        }

        .pb-stage {
            background: #e5f1fb;
        }

        :root {
            --frame-color: <?= htmlspecialchars($meta['border']) ?>;
            --frame-bg: <?= htmlspecialchars($meta['bg']) ?>;
        }

        .pb-wrap {
            max-width: 1120px;
            margin: 18px auto 48px;
            padding: 0 24px;
            font-family: 'Poppins', sans-serif;
            color: #203c54;
        }

        .pb-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px;
            margin-bottom: 18px;
            background: #f9fcff;
            border: 1.5px solid #c9dff4;
            border-radius: 16px;
        }

        .pb-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pb-code {
            background: #244c6b;
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 7px 11px;
            border-radius: 10px;
        }

        .pb-bar-left small {
            display: block;
            color: #52708a;
        }

        .pb-controls {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pb-controls select,
        .pb-btn {
            font-family: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 9px 14px;
            border-radius: 11px;
            border: 1.5px solid #c9dff4;
            cursor: pointer;
        }

        .pb-controls select {
            background: #fff;
            color: #244c6b;
        }

        .pb-grid {
            display: grid;
            grid-template-columns: 1.35fr 0.85fr;
            gap: 18px;
            align-items: start;
        }

        .pb-card {
            background: #fff;
            border: 1.5px solid #c9dff4;
            border-radius: 18px;
            padding: 16px;
        }

        .pb-stage {
            position: relative;
            aspect-ratio: 4 / 3;
            background: var(--frame-bg);
            border: 10px solid var(--frame-color);
            border-radius: 16px;
            overflow: hidden;
        }

        .pb-stage video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .pb-stage video.is-mirror {
            transform: scaleX(-1);
        }

        .pb-overlay {
            position: absolute;
            inset: 0;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 12px;
        }

        .pb-chip {
            align-self: flex-start;
            background: rgba(25, 55, 79, 0.8);
            color: #fff;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .pb-caption {
            background: rgba(249, 252, 255, 0.92);
            color: #244c6b;
            border: 1.5px solid var(--frame-color);
            border-radius: 10px;
            padding: 6px 12px;
            text-align: center;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .pb-countdown {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(25, 55, 79, 0.45);
            color: #fff;
            font-size: 4rem;
            font-weight: 700;
        }

        .pb-countdown.is-active {
            display: flex;
        }

        .pb-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .pb-btn-soft {
            background: #eef6fd;
            color: #244c6b;
        }

        .pb-btn-primary {
            background: #244c6b;
            border-color: #244c6b;
            color: #fff;
        }

        .pb-status {
            margin: 10px 0 0;
            font-size: 0.84rem;
            color: #52708a;
        }

        .pb-shots {
            display: grid;
            gap: 12px;
        }

        .pb-shot {
            border: 1.5px solid #c9dff4;
            border-radius: 12px;
            padding: 8px;
            background: #f9fcff;
        }

        .pb-shot img {
            width: 100%;
            border-radius: 8px;
            display: block;
        }

        .pb-shot-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
            font-size: 0.82rem;
        }

        .pb-shot-meta a {
            color: #244c6b;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 860px) {
            .pb-grid { grid-template-columns: 1fr; }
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
                </ul>
            </nav>
            <div class="nav-icon">
                <a href="../admin/login.php" class="btn-login">
                    <i class="fa-solid fa-user-lock"></i> Login
                </a>
            </div>
        </div>
    </header>

    <main class="pb-wrap">
        <section class="pb-bar">
            <div class="pb-bar-left">
                <span class="pb-code" id="pbCode"><?= htmlspecialchars($meta['kode']) ?></span>
                <div>
                    <strong id="pbTitle">Tema: <?= htmlspecialchars($temaAktif) ?></strong>
                    <small id="pbTag"><?= htmlspecialchars($meta['tag']) ?></small>
                </div>
            </div>
            <div class="pb-controls">
                <select id="pbThemeSelect" aria-label="Pilih tema negara">
                    <?php foreach ($themes as $nama => $info): ?>
                        <option value="<?= htmlspecialchars($nama, ENT_QUOTES) ?>" <?= $nama === $temaAktif ? 'selected' : '' ?>>
                            <?= htmlspecialchars($nama) ?> (<?= htmlspecialchars($info['kode']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <select id="pbFrameStyle" aria-label="Pilih gaya frame">
                    <option value="polaroid">Frame Polaroid</option>
                    <option value="strip">Frame Border Tebal</option>
                    <option value="minimal">Frame Minimalis</option>
                </select>
            </div>
        </section>

        <div class="pb-grid">
            <section class="pb-card">
                <div class="pb-stage" id="pbStage">
                    <video id="pbVideo" class="is-mirror" autoplay playsinline muted></video>
                    <div class="pb-overlay">
                        <span class="pb-chip" id="pbChip"><?= htmlspecialchars($meta['kode']) ?> · SNAP YOUR SOUNDS</span>
                        <div class="pb-caption" id="pbCaption"><?= htmlspecialchars($temaAktif) ?> Edition</div>
                    </div>
                    <div class="pb-countdown" id="pbCountdown">3</div>
                </div>

                <div class="pb-actions">
                    <button type="button" class="pb-btn pb-btn-soft" id="btnStartCam"><i class="fa-solid fa-video"></i> Nyalakan Kamera</button>
                    <button type="button" class="pb-btn pb-btn-primary" id="btnSnap"><i class="fa-solid fa-camera"></i> Jepret (3s)</button>
                    <button type="button" class="pb-btn pb-btn-soft" id="btnMirror"><i class="fa-solid fa-arrows-left-right"></i> Mirror</button>
                </div>
                <p class="pb-status" id="pbStatus">Klik "Nyalakan Kamera" untuk mulai preview.</p>
            </section>

            <aside class="pb-card">
                <h3 style="margin:0 0 12px; color:#244c6b;">Hasil Jepretan</h3>
                <div class="pb-shots" id="pbShots">
                    <p class="pb-status" id="pbEmpty">Belum ada hasil foto.</p>
                </div>
            </aside>
        </div>
    </main>

    <canvas id="pbCanvas" width="960" height="720" hidden></canvas>

    <script>
    (() => {
      const THEMES = <?= json_encode($themes, JSON_UNESCAPED_UNICODE) ?>;
      const video = document.getElementById('pbVideo');
      const canvas = document.getElementById('pbCanvas');
      const ctx = canvas.getContext('2d');
      const stage = document.getElementById('pbStage');
      const themeSelect = document.getElementById('pbThemeSelect');
      const frameStyleSelect = document.getElementById('pbFrameStyle');
      const countdownEl = document.getElementById('pbCountdown');
      const statusEl = document.getElementById('pbStatus');
      const shotsEl = document.getElementById('pbShots');

      let stream = null;
      let mirror = true;
      let busy = false;
      let currentTema = themeSelect.value;

      function applyTheme(tema) {
        currentTema = tema;
        sessionStorage.setItem('sys_tema', tema);
        const info = THEMES[tema] || THEMES['Indonesia'];
        document.documentElement.style.setProperty('--frame-color', info.border);
        document.documentElement.style.setProperty('--frame-bg', info.bg);
        document.getElementById('pbCode').textContent = info.kode;
        document.getElementById('pbTitle').textContent = `Tema: ${tema}`;
        document.getElementById('pbTag').textContent = info.tag;
        document.getElementById('pbChip').textContent = `${info.kode} · SNAP YOUR SOUNDS`;
        document.getElementById('pbCaption').textContent = `${tema} Edition`;
        video.style.filter = info.filter;
      }

      themeSelect.addEventListener('change', () => {
        const next = themeSelect.value;
        applyTheme(next);
        const url = new URL(window.location.href);
        url.searchParams.set('tema', next);
        history.replaceState(null, '', url.toString());
      });

      frameStyleSelect.addEventListener('change', () => {
        const s = frameStyleSelect.value;
        stage.style.borderWidth = s === 'strip' ? '18px' : s === 'minimal' ? '4px' : '10px';
      });

      async function startCamera() {
        try {
          if (stream) stream.getTracks().forEach(t => t.stop());
          stream = await navigator.mediaDevices.getUserMedia({
            video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: 'user' },
            audio: false
          });
          video.srcObject = stream;
          statusEl.textContent = 'Kamera aktif.';
        } catch (e) {
          statusEl.textContent = 'Kamera gagal dibuka. Cek izin browser atau pastikan pakai localhost.';
        }
      }

      const wait = ms => new Promise(r => setTimeout(r, ms));

      async function snapPhoto() {
        if (busy) return;
        if (!stream) await startCamera();
        if (!stream) return;

        busy = true;
        for (let i = 3; i >= 1; i--) {
          countdownEl.textContent = i;
          countdownEl.classList.add('is-active');
          await wait(750);
        }
        countdownEl.classList.remove('is-active');

        const info = THEMES[currentTema] || THEMES['Indonesia'];
        const style = frameStyleSelect.value;
        const pad = style === 'strip' ? 44 : style === 'minimal' ? 16 : 28;
        const bottomPad = style === 'polaroid' ? 92 : pad;

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = info.bg;
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        const x = pad, y = pad, w = canvas.width - pad * 2, h = canvas.height - pad - bottomPad;
        ctx.save();
        ctx.beginPath();
        ctx.rect(x, y, w, h);
        ctx.clip();
        ctx.filter = info.filter;
        if (mirror) {
          ctx.translate(x + w, y);
          ctx.scale(-1, 1);
          ctx.drawImage(video, 0, 0, w, h);
        } else {
          ctx.drawImage(video, x, y, w, h);
        }
        ctx.restore();

        ctx.strokeStyle = info.border;
        ctx.lineWidth = 8;
        ctx.strokeRect(4, 4, canvas.width - 8, canvas.height - 8);

        ctx.fillStyle = '#244c6b';
        ctx.font = '700 24px Poppins, sans-serif';
        ctx.fillText(`SNAP YOUR SOUNDS · ${info.kode}`, pad + 8, canvas.height - 34);
        ctx.fillStyle = '#52708a';
        ctx.font = '500 20px Poppins, sans-serif';
        ctx.fillText(currentTema, canvas.width - pad - 220, canvas.height - 34);

        const dataUrl = canvas.toDataURL('image/png');
        const empty = document.getElementById('pbEmpty');
        if (empty) empty.remove();

        const slug = currentTema.toLowerCase().replace(/\s+/g, '-');
        const card = document.createElement('div');
        card.className = 'pb-shot';
        card.innerHTML = `
          <img src="${dataUrl}" alt="Hasil ${currentTema}">
          <div class="pb-shot-meta">
            <span>${info.kode} · ${currentTema}</span>
            <a href="${dataUrl}" download="snap-${slug}.png">Download</a>
          </div>
        `;
        shotsEl.prepend(card);
        statusEl.textContent = `Foto tema ${currentTema} tersimpan.`;
        busy = false;
      }

      document.getElementById('btnStartCam').addEventListener('click', startCamera);
      document.getElementById('btnSnap').addEventListener('click', snapPhoto);
      document.getElementById('btnMirror').addEventListener('click', () => {
        mirror = !mirror;
        video.classList.toggle('is-mirror', mirror);
      });

      applyTheme(currentTema);
    })();
    </script>
</body>
</html>