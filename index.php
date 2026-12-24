<?php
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
    <title>tubes</title>
    <link rel="stylesheet" href="css/style-index.css?v=4">

    <!-- poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Pixelify+Sans:wght@400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                          <li><a href="index.php"<?= navActive('index.php') ?>>home</a></li>
                          <li><a href="halaman/music.php"<?= navActive('music.php') ?>>music</a></li>
                          <li><a href="halaman/photobooth.php"<?= navActive('photobooth.php') ?>>photobooth</a></li>
                          <li><a href="halaman/frame.php"<?= navActive('frame.php') ?>>layout</a></li>
                          <li><a href="halaman/contact.php"<?= navActive('contact.php') ?>>contact</a></li>
                          <li><a href="halaman/about.php"<?= navActive('about.php') ?>>about</a></li>
                      </ul>
                  </nav>
                </ul>
            </nav>
            <div class="nav-icon">
                <a href="admin/login.php" class="btn-login">
                    <i class="fa-solid fa-user-lock"></i> Login
                </a>
            </div>
        </div>
    </header>

    <!-- hero section -->
    <div class="content">
        <!-- area dekade/pemilihan tahun -->
        <input type="radio" name="world" id="crEng" class="negara">
        <input type="radio" name="world" id="crUsa" class="negara">
        <input type="radio" name="world" id="crJpn" class="negara">
        <input type="radio" name="world" id="crKor" class="negara">
        <input type="radio" name="world" id="crChn" class="negara">
        <input type="radio" name="world" id="crPhl" class="negara">
        <input type="radio" name="world" id="crIdn" class="negara">
        <input type="radio" name="world" id="crInd" class="negara">
        <input type="radio" name="world" id="crIta" class="negara">
        <input type="radio" name="world" id="crRus" class="negara">

        <!-- area gambar bola dunia -->
        <section class="isi">
            <!-- tombol kanan dan explore -->
            <div class="bagian-kanan">
                <button type="button" class="btn-kanan" id="btnResetGlobe" aria-label="layers">&#128218;</button>
                <a href="#" class="explore" id="btnExplorePremium"><span>Explore</span><strong>Premium</strong></a>
            </div>

            <!-- bumi 3D -->
            <div class="bumi">
                <div id="globe-container"></div>
            </div>

            <!-- zoom -->
            <div class="zoom">
                <button type="button" id="btnZoomIn" aria-label="perbesar">+</button>
                <button type="button" id="btnZoomOut" aria-label="perkecil">&minus;</button>
            </div>

            <!-- area tab dekade/pemilihan tahun -->
            <div class="bar-dekade">
                <div class="tabs">
                    <label for="crEng" class="tab"><span class="knob"></span><span class="label-text">GBR</span></label>
                    <label for="crUsa" class="tab"><span class="knob"></span><span class="label-text">USA</span></label>
                    <label for="crJpn" class="tab"><span class="knob"></span><span class="label-text">JPN</span></label>
                    <label for="crKor" class="tab"><span class="knob"></span><span class="label-text">KOR</span></label>
                    <label for="crChn" class="tab"><span class="knob"></span><span class="label-text">CHN</span></label>
                    <label for="crPhl" class="tab"><span class="knob"></span><span class="label-text">PHL</span></label>
                    <label for="crIdn" class="tab"><span class="knob"></span><span class="label-text">IDN</span></label>
                    <label for="crInd" class="tab"><span class="knob"></span><span class="label-text">IND</span></label>
                    <label for="crIta" class="tab"><span class="knob"></span><span class="label-text">ITA</span></label>
                    <label for="crRus" class="tab"><span class="knob"></span><span class="label-text">RUS</span></label>
                </div>
            </div>

            <!-- info lagu -->
            <div class="player">
                <div class="player-left">
                    <img src="img/cover.png" alt="cover" class="gambar-cover">
                </div>

                <div class="now">
                    <div class="now-top">
                        <p class="lagu">House In The Wood</p>
                        <p class="artis">Long Arm - Kellion/The Stories Of A Young Boy</p>
                    </div>
                    <span class="time">04:43</span>
                </div>

                <div class="kontrol-grup">
                    <div class="tombol">
                        <button type="button" class="bulat" aria-label="suka"><i class="fa-solid fa-heart"></i></button>
                        <button type="button" class="bulat" aria-label="bagikan"><i class="fa-solid fa-share"></i></button>
                        <button type="button" class="bulat" aria-label="tambah ke daftar putar"><i class="fa-solid fa-bars"></i></button>
                    </div>

                    <div class="tombol">
                        <button type="button" class="bulat biru" aria-label="putar ulang"><i class="fa-solid fa-arrow-rotate-left"></i></button>
                        <button type="button" class="bulat" aria-label="putar"><i class="fa-solid fa-play"></i></button>
                        <button type="button" class="bulat" aria-label="lagu berikutnya"><i class="fa-solid fa-forward-fast"></i></button>
                    </div>

                    <div class="volume">
                        <input type="range" class="vol" min="0" max="100" value="60" aria-label="volume">
                    </div>
                </div>

                <div class="discover">
                    <img src="img/icon.png" alt="gambar icon">
                    <div class="discover-teks">
                        <p class="label">DISCOVERED BY</p>
                        <p class="nama">Subteal</p>
                        <p class="negara" id="infoNegara">France</p>
                        <p class="kutipan">Graphic design, turntablism &amp; records collections // www.subteal.fr</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- pop up -->
    <div class="pb-modal-backdrop" id="photoboothModal" role="dialog" aria-modal="true" aria-labelledby="pbModalTitle">
      <div class="pb-modal-card">
          <div class="pb-modal-header">
              <div class="pb-header-title">
                  <span>Let's Snap This Theme!</span>
                  <span class="pb-badge" id="pbBadge">PHL</span>
              </div>
              <button type="button" class="pb-close" id="pbBtnClose" aria-label="Tutup">&times;</button>
          </div>
          <div class="pb-modal-body">
              <div class="pb-icon-box">
                  <i class="fa-solid fa-camera-retro"></i>
              </div>
              <div class="pb-copy">
                  <h3 id="pbModalTitle">Tema Photobooth: Philippines</h3>
                  <p id="pbModalText">Apakah Anda Ingin Mencoba Photobooth Bertema Negara ini?</p>
              </div>
          </div>
          <div class="pb-modal-actions">
              <button type="button" class="pb-btn pb-btn-no" id="pbBtnNo">Tidak</button>
              <button type="button" class="pb-btn pb-btn-yes" id="pbBtnYes">
                  <i class="fa-solid fa-arrow-right"></i> Mau, Coba Sekarang
              </button>
          </div>
      </div>
    </div>

    <!-- explore premium -->
    <div id="premiumModal" class="pm-overlay" aria-hidden="true">
        <div class="pm-card" role="dialog" aria-modal="true" aria-labelledby="pmTitle">
            <button type="button" class="pm-close" id="pmClose" aria-label="Tutup">&times;</button>

            <div class="pm-head">
                <span class="pm-badge">PREMIUM</span>
                <h3 id="pmTitle">Snap Your Sounds Premium</h3>
                <p>Buka semua frame eksklusif, tanpa watermark, dan filter negara lengkap. Dengarkan musik sepuasnya</p>
            </div>

            <div class="pm-plans">
                <label class="pm-plan active">
                    <input type="radio" name="pm_plan" value="19000" data-name="Bulanan" checked>
                    <div>
                        <strong>Bulanan</strong>
                        <span>Akses semua fitur 30 hari</span>
                    </div>
                    <b class="pm-price">Rp19.000</b>
                </label>

                <label class="pm-plan">
                    <input type="radio" name="pm_plan" value="149000" data-name="Tahunan">
                    <div>
                        <strong>Tahunan</strong>
                        <span>Hemat 35% + frame edisi khusus</span>
                    </div>
                    <b class="pm-price">Rp149.000</b>
                </label>
            </div>

            <div class="pm-methods">
                <p class="pm-label">Metode Pembayaran</p>
                <div class="pm-method-grid">
                    <label class="pm-method active">
                        <input type="radio" name="pm_method" value="QRIS" checked>
                        QRIS
                    </label>
                    <label class="pm-method">
                        <input type="radio" name="pm_method" value="DANA / OVO">
                        DANA / OVO
                    </label>
                    <label class="pm-method">
                        <input type="radio" name="pm_method" value="Transfer Bank">
                        Transfer Bank
                    </label>
                </div>
            </div>

            <div class="pm-summary">
                <span>Total Bayar</span>
                <strong id="pmTotal">Rp19.000</strong>
            </div>

            <button type="button" id="pmPayBtn" class="pm-pay-btn">Bayar Sekarang</button>
            <p id="pmStatus" class="pm-status"></p>
        </div>
    </div>

    <!-- footer -->
    <footer class="site-footer">
        <div class="jendela">
            <div class="jdl-jendela">
                <span class="strip"></span>
                <h2>Join Our WigglyPaint Community</h2>
                <span class="strip"></span>
            </div>

            <div class="body-jendela">
                <p>Start creating amazing wiggle and paint art today!</p>

                <ul class="foot-link">
                    <li><a href="#">About WigglyPaint</a></li>
                    <li><a href="#">Community</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">WigglyPaint Changelog</a></li>
                    <li><a href="#">Contact WigglyPaint Team</a></li>
                    <li><a href="#">AI Video Tools</a></li>
                </ul>
                <ul class="foot-link">
                    <li><a href="#">AI Design Tools</a></li>
                    <li><a href="#">DualShot Recorder</a></li>
                    <li><a href="#">OCDrama &middot; AI Text Game</a></li>
                </ul>

                <hr>

                <p>LANGUAGES:</p>
                <ul class="bhs">
                    <li><a href="#">English</a></li>
                    <!-- <li><a href="#">中文</a></li>
                    <li><a href="#">繁體中文</a></li>
                    <li><a href="#">日本語</a></li>
                    <li><a href="#">한국어</a></li> -->
                    <li><a href="#">Bahasa Malaysia</a></li>
                    <li><a href="#">Bahasa Indonesia</a></li>
                    <!-- <li><a href="#">Tiếng Việt</a></li>
                    <li><a href="#">Español</a></li>
                    <li><a href="#">ภาษาไทย</a></li>
                    <li><a href="#">Português</a></li>
                    <li><a href="#">Polski</a></li>
                    <li><a href="#">Deutsch</a></li>
                    <li><a href="#">Français</a></li>
                    <li><a href="#">Русский</a></li> -->
                </ul>
                <ul class="bhs">
                    <!-- <li><a href="#">Italiano</a></li>
                    <li><a href="#">Nederlands</a></li>
                    <li><a href="#">Türkçe</a></li>
                    <li><a href="#">عربى</a></li>
                    <li><a href="#">हिन्दी</a></li> -->
                </ul>

                <hr>

                <p class="copyright">&copy; 2024 WigglyPaint. Made with by Internet Janitor.</p>
            </div>
        </div>
    </footer>

    <script type="importmap">
    {
      "imports": {
        "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
        "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
      }
    }
    </script>

    <script type="module">
    import * as THREE from 'three';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

    const PALET_BIRU = {
      ambient: 0xdbeeff,
      rim: 0x5fa4d6,
      glow: 0x7cb8e6,
      ring: 0x3b74a1,
      pin: 0x244c6b,
      pinActive: 0x58a6e0
    };

    const container = document.getElementById('globe-container');
    const infoNegara = document.getElementById('infoNegara');

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(0, 0.2, 3.15);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.enablePan = false;
    controls.minDistance = 2.05;
    controls.maxDistance = 4.6;

    scene.add(new THREE.AmbientLight(PALET_BIRU.ambient, 1.25));

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.2);
    keyLight.position.set(4, 3, 5);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(PALET_BIRU.rim, 0.9);
    rimLight.position.set(-4, -2, -3);
    scene.add(rimLight);

    const globeGroup = new THREE.Group();
    scene.add(globeGroup);

    const radius = 1.08;
    const textureLoader = new THREE.TextureLoader();

    const earthMesh = new THREE.Mesh(
      new THREE.SphereGeometry(radius, 64, 64),
      new THREE.MeshStandardMaterial({
        map: textureLoader.load('https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg'),
        bumpMap: textureLoader.load('https://unpkg.com/three-globe/example/img/earth-topology.png'),
        bumpScale: 0.025,
        roughness: 0.65,
        metalness: 0.08
      })
    );
    globeGroup.add(earthMesh);

    const cloudsMesh = new THREE.Mesh(
      new THREE.SphereGeometry(radius + 0.022, 48, 48),
      new THREE.MeshStandardMaterial({
        map: textureLoader.load('https://unpkg.com/three-globe/example/img/earth-clouds.png'),
        transparent: true,
        opacity: 0.42,
        depthWrite: false
      })
    );
    globeGroup.add(cloudsMesh);

    const glowMesh = new THREE.Mesh(
      new THREE.SphereGeometry(radius + 0.08, 48, 48),
      new THREE.MeshBasicMaterial({
        color: PALET_BIRU.glow,
        transparent: true,
        opacity: 0.14,
        side: THREE.BackSide
      })
    );
    globeGroup.add(glowMesh);

    const ringMesh = new THREE.Mesh(
      new THREE.RingGeometry(radius + 0.28, radius + 0.295, 100),
      new THREE.MeshBasicMaterial({
        color: PALET_BIRU.ring,
        transparent: true,
        opacity: 0.45,
        side: THREE.DoubleSide
      })
    );
    ringMesh.rotation.x = Math.PI / 2.4;
    ringMesh.rotation.y = 0.25;
    scene.add(ringMesh);

    function latLonToVector3(lat, lon, r) {
      const phi = (90 - lat) * (Math.PI / 180);
      const theta = (lon + 180) * (Math.PI / 180);
      return new THREE.Vector3(
        -r * Math.sin(phi) * Math.cos(theta),
        r * Math.cos(phi),
        r * Math.sin(phi) * Math.sin(theta)
      );
    }

    const negaraList = [
      { nama: 'Indonesia', lat: -2.5, lon: 118.0 },
      { nama: 'Japan', lat: 36.2, lon: 138.2 },
      { nama: 'South Korea', lat: 35.9, lon: 127.8 },
      { nama: 'France', lat: 46.2, lon: 2.2 }
    ];

    const pinMeshes = [];
    let negaraAktif = null;

    negaraList.forEach((item) => {
      const pin = new THREE.Mesh(
        new THREE.SphereGeometry(0.036, 20, 20),
        new THREE.MeshBasicMaterial({ color: PALET_BIRU.pin })
      );
      pin.position.copy(latLonToVector3(item.lat, item.lon, radius + 0.035));
      pin.userData = item;
      earthMesh.add(pin);
      pinMeshes.push(pin);
    });

    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2();

    renderer.domElement.addEventListener('click', (event) => {
      const rect = renderer.domElement.getBoundingClientRect();
      pointer.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
      pointer.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

      raycaster.setFromCamera(pointer, camera);
      const hits = raycaster.intersectObjects(pinMeshes);
      if (hits.length > 0) {
        const dipilih = hits[0].object.userData.nama;
        negaraAktif = dipilih;
        if (infoNegara) infoNegara.textContent = dipilih;
        document.dispatchEvent(new CustomEvent('negaraDipilih', { detail: { negara: dipilih } }));
      }
    });

    document.getElementById('btnZoomIn').addEventListener('click', () => {
      camera.position.z = Math.max(controls.minDistance, camera.position.z - 0.35);
    });

    document.getElementById('btnZoomOut').addEventListener('click', () => {
      camera.position.z = Math.min(controls.maxDistance, camera.position.z + 0.35);
    });

    document.getElementById('btnResetGlobe').addEventListener('click', () => {
      camera.position.set(0, 0.2, 3.15);
      controls.reset();
      negaraAktif = null;
    });

    let autoRotate = true;
    renderer.domElement.addEventListener('pointerdown', () => { autoRotate = false; });

    window.addEventListener('resize', () => {
      if (!container.clientWidth || !container.clientHeight) return;
      camera.aspect = container.clientWidth / container.clientHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(container.clientWidth, container.clientHeight);
    });

    const clock = new THREE.Clock();

    function animate() {
      requestAnimationFrame(animate);
      const elapsed = clock.getElapsedTime();

      if (autoRotate) {
        earthMesh.rotation.y += 0.0028;
      }
      cloudsMesh.rotation.y += 0.0038;
      ringMesh.rotation.z += 0.0015;

      pinMeshes.forEach((pin, idx) => {
        const isSelected = pin.userData.nama === negaraAktif;
        const pulse = 1 + Math.sin(elapsed * 3.5 + idx) * (isSelected ? 0.28 : 0.14);
        const baseScale = isSelected ? 1.45 : 1.0;
        pin.scale.setScalar(baseScale * pulse);
        pin.material.color.setHex(isSelected ? PALET_BIRU.pinActive : PALET_BIRU.pin);
      });

      controls.update();
      renderer.render(scene, camera);
    }
    animate();
    </script>

    <script>
      // pop up photobooth
      (() => {
        const PHOTOBOOTH_URL = 'halaman/photobooth.php';

        const negaraMap = {
          crEng: { nama: 'United Kingdom', kode: 'GBR' },
          crUsa: { nama: 'United States', kode: 'USA' },
          crJpn: { nama: 'Japan', kode: 'JPN' },
          crKor: { nama: 'South Korea', kode: 'KOR' },
          crChn: { nama: 'China', kode: 'CHN' },
          crPhl: { nama: 'Philippines', kode: 'PHL' },
          crIdn: { nama: 'Indonesia', kode: 'IDN' },
          crInd: { nama: 'India', kode: 'IND' },
          crIta: { nama: 'Italy', kode: 'ITA' },
          crRus: { nama: 'Russia', kode: 'RUS' }
        };

        const modal = document.getElementById('photoboothModal');
        const badge = document.getElementById('pbBadge');
        const modalTitle = document.getElementById('pbModalTitle');
        const modalText = document.getElementById('pbModalText');
        const btnYes = document.getElementById('pbBtnYes');
        const btnNo = document.getElementById('pbBtnNo');
        const btnClose = document.getElementById('pbBtnClose');

        let pendingNegara = null;

        function bukaPopup(item) {
          pendingNegara = item.nama;
          badge.textContent = item.kode;
          modalTitle.textContent = `Tema Photobooth: ${item.nama}`;
          modalText.textContent = 'Apakah Anda Ingin Mencoba Photobooth dengan Tema Negara Ini?';
          modal.classList.add('is-open');
        }

        function tutupPopup() {
          modal.classList.remove('is-open');
          pendingNegara = null;
        }

        document.querySelectorAll('.bar-dekade .tab[for]').forEach((label) => {
          label.addEventListener('click', (e) => {
            const targetId = label.getAttribute('for');
            const item = negaraMap[targetId];
            if (!item) return;
            e.preventDefault();
            bukaPopup(item);
          });
        });

        btnNo.addEventListener('click', tutupPopup);
        btnClose.addEventListener('click', tutupPopup);

        btnYes.addEventListener('click', () => {
          if (!pendingNegara) return;
          window.location.href = `${PHOTOBOOTH_URL}?tema=${encodeURIComponent(pendingNegara)}`;
        });

        modal.addEventListener('click', (e) => {
          if (e.target === modal) tutupPopup();
        });

        document.addEventListener('keydown', (e) => {
          if (e.key === 'Escape' && modal.classList.contains('is-open')) tutupPopup();
        });
      })();

      // explore premium
      const modal = document.getElementById('premiumModal');
      const openBtn = document.getElementById('btnExplorePremium');
      const closeBtn = document.getElementById('pmClose');
      const totalEl = document.getElementById('pmTotal');
      const payBtn = document.getElementById('pmPayBtn');
      const statusEl = document.getElementById('pmStatus');

      const formatRp = (num) => 'Rp' + Number(num).toLocaleString('id-ID');

      openBtn.addEventListener('click', (e) => {
        e.preventDefault();
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        statusEl.textContent = '';
      });

      function closeModal() {
          modal.classList.remove('show');
          modal.setAttribute('aria-hidden', 'true');
      }

      closeBtn.addEventListener('click', closeModal);
      modal.addEventListener('click', (e) => {
          if (e.target === modal) closeModal();
      });

      document.querySelectorAll('.pm-plan').forEach((label) => {
          label.addEventListener('click', () => {
              document.querySelectorAll('.pm-plan').forEach((el) => el.classList.remove('active'));
              label.classList.add('active');
              const input = label.querySelector('input');
              input.checked = true;
              totalEl.textContent = formatRp(input.value);
          });
      });

      document.querySelectorAll('.pm-method').forEach((label) => {
          label.addEventListener('click', () => {
              document.querySelectorAll('.pm-method').forEach((el) => el.classList.remove('active'));
              label.classList.add('active');
              label.querySelector('input').checked = true;
          });
      });

      payBtn.addEventListener('click', () => {
          const plan = document.querySelector('input[name="pm_plan"]:checked');
          const method = document.querySelector('input[name="pm_method"]:checked');
          statusEl.textContent = `Simulasi berhasil: Paket ${plan.dataset.name} via ${method.value} (${formatRp(plan.value)}).`;
      });
    </script>
</body>
</html>