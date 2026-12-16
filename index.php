<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tubes</title>
    <link rel="stylesheet" href="css/style-index.css?v=2">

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
                    <li><a href="index.php">home</a></li>
                    <li><a href="/halaman/adfree.php">Ad-Free</a></li>
                    <li><a href="/halaman/about.php">about</a></li>
                    <li><a href="/halaman/privpolicy.php">privacy policy</a></li>
                    <li><a href="/halaman/spotlight.php">spotlight</a></li>
                    <li><a href="/halaman/contact.php">contact</a></li>
                    <li><a href="/halaman/layout.php">choose layout</a></li>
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
        <input type="radio" name="dekade" id="th1900" class="tahun">
        <input type="radio" name="dekade" id="th1910" class="tahun">
        <input type="radio" name="dekade" id="th1920" class="tahun">
        <input type="radio" name="dekade" id="th1930" class="tahun">
        <input type="radio" name="dekade" id="th1940" class="tahun">
        <input type="radio" name="dekade" id="th1950" class="tahun">
        <input type="radio" name="dekade" id="th1960" class="tahun">
        <input type="radio" name="dekade" id="th1970" class="tahun">
        <input type="radio" name="dekade" id="th1980" class="tahun">
        <input type="radio" name="dekade" id="th1990" class="tahun">
        <input type="radio" name="dekade" id="th2000" class="tahun">
        <input type="radio" name="dekade" id="th2010" class="tahun" checked>
        <input type="radio" name="dekade" id="thnow" class="tahun"> 

        <!-- area gambar bola dunia -->
        <section class="isi">
                <!-- tombol kanan dan explore -->
            <div class="bagian-kanan">
                <button type="button" class="btn-kanan" id="btnResetGlobe" aria-label="layers">📚</button>
                <a href="#" class="explore"><span>Explore</span><strong>Premium</strong></a>
            </div>

                <!-- bumi 3D -->
            <div class="bumi">
                <div id="globe-container" style="width: 100%; height: 380px; border-radius: 20px; overflow: hidden;"></div>
            </div>

                <!-- zoom -->
            <div class="zoom">
                <button type="button" id="btnZoomIn" aria-label="perbesar">+</button>
                <button type="button" id="btnZoomOut" aria-label="perkecil">&minus;</button>
            </div>

            <!-- area tab dekade/pemilihan tahun -->
            <div class="bar-dekade">
                <div class="tabs">
                    <label for="th1900" class="tab"><span class="knob"></span><span class="label-text">1900</span></label>
                    <label for="th1910" class="tab"><span class="knob"></span><span class="label-text">1910</span></label>
                    <label for="th1920" class="tab"><span class="knob"></span><span class="label-text">1920</span></label>
                    <label for="th1930" class="tab"><span class="knob"></span><span class="label-text">1930</span></label>
                    <label for="th1940" class="tab"><span class="knob"></span><span class="label-text">1940</span></label>
                    <label for="th1950" class="tab"><span class="knob"></span><span class="label-text">1950</span></label>
                    <label for="th1960" class="tab"><span class="knob"></span><span class="label-text">1960</span></label>
                    <label for="th1970" class="tab"><span class="knob"></span><span class="label-text">1970</span></label>
                    <label for="th1980" class="tab"><span class="knob"></span><span class="label-text">1980</span></label>
                    <label for="th1990" class="tab"><span class="knob"></span><span class="label-text">1990</span></label>
                    <label for="th2000" class="tab"><span class="knob"></span><span class="label-text">2000</span></label>
                    <label for="th2010" class="tab"><span class="knob"></span><span class="label-text">2010</span></label>
                    <label for="thnow" class="tab"><span class="knob"></span><span class="label-text">NOW</span></label>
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
                        <button type="button" class="bulat" aria-label="suka">&#9829; 211</button>
                        <button type="button" class="bulat" aria-label="bagikan">&#8599;</button>
                        <button type="button" class="bulat" aria-label="tambah ke daftar putar">&#9776;</button>
                    </div>

                    <div class="tombol">
                        <button type="button" class="bulat biru" aria-label="putar ulang">&#8634;</button>
                        <button type="button" class="bulat" aria-label="putar">&#9654;</button>
                        <button type="button" class="bulat" aria-label="lagu berikutnya">&#9197;</button>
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
                        <p class="kutipan">Graphic design, turntablism & records collections // www.subteal.fr</p>
                    </div>
                </div>
            </div>
        </section>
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
                    <li><a href="#">中文</a></li>
                    <li><a href="#">繁體中文</a></li>
                    <li><a href="#">日本語</a></li>
                    <li><a href="#">한국어</a></li>
                    <li><a href="#">Bahasa Malaysia</a></li>
                    <li><a href="#">Bahasa Indonesia</a></li>
                    <li><a href="#">Tiếng Việt</a></li>
                    <li><a href="#">Español</a></li>
                    <li><a href="#">ภาษาไทย</a></li>
                    <li><a href="#">Português</a></li>
                    <li><a href="#">Polski</a></li>
                    <li><a href="#">Deutsch</a></li>
                    <li><a href="#">Français</a></li>
                    <li><a href="#">Русский</a></li>
                </ul>
                <ul class="bhs">
                    <li><a href="#">Italiano</a></li>
                    <li><a href="#">Nederlands</a></li>
                    <li><a href="#">Türkçe</a></li>
                    <li><a href="#">عربى</a></li>
                    <li><a href="#">हिन्दी</a></li>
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

    scene.add(new THREE.AmbientLight(0xffe6f0, 1.25));

    const keyLight = new THREE.DirectionalLight(0xffffff, 1.2);
    keyLight.position.set(4, 3, 5);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0xff7eb3, 0.9);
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
        color: 0xff85b3,
        transparent: true,
        opacity: 0.14,
        side: THREE.BackSide
      })
    );
    globeGroup.add(glowMesh);

    const ringMesh = new THREE.Mesh(
      new THREE.RingGeometry(radius + 0.28, radius + 0.295, 100),
      new THREE.MeshBasicMaterial({
        color: 0xe0578a,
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
        new THREE.MeshBasicMaterial({ color: 0xc2255c })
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
        pin.material.color.setHex(isSelected ? 0xff2a7a : 0xc2255c);
      });

      controls.update();
      renderer.render(scene, camera);
    }
    animate();
    </script>
</body>
</html>