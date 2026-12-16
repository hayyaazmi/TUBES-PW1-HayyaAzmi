<?php
session_start();
if (!isset($_SESSION['id_pengguna'])) { //ubah ke login, tapi belum berfungsi
    header('location: login.php');
    exit;
}

$modul = isset($_GET['modul']) ? preg_replace('/[^a-z0-9_-]/i', '', $_GET['modul']) : '';
$sub   = isset($_GET['page']) ? preg_replace('/[^a-z0-9_-]/i', '', $_GET['page']) : '';

$page          = 'page/dashboard-main.php';
$halamanHilang = '';

if ($modul !== '' && $sub !== '') {
    $target = "page/$modul/$sub.php";
    if (file_exists($target)) {
        $page = $target;
    } else {
        $halamanHilang = "admin/$target";
        $modul         = '';
    }
} elseif ($modul !== '') {
    $halamanHilang = "admin/page/$modul/";
    $modul         = '';
}

$labelModul = [
    ''               => ['Dashboard', 'fa-tachometer-alt'],
    'about'          => ['About', 'fa-address-card'],
    'music'          => ['Music', 'fa-music'],
    'ad-free'        => ['Ad-Free', 'fa-ad'],
    'privacy-policy' => ['Privacy Policy', 'fa-shield-halved'],
    'spotlight'      => ['Spotlight', 'fa-person-rays'],
    'contact'        => ['Contact', 'fa-id-card-alt'],
    'layout'         => ['Layout', 'fa-border-all'],
    'profil'         => ['Profile', 'fa-user-gear'],
];

$judul = $labelModul[$modul][0] ?? ucfirst($modul);
$ikon  = $labelModul[$modul][1] ?? 'fa-tachometer-alt';

function aktif($nama, $modul)
{
    return $nama === $modul ? 'active' : '';
}
?>
<!doctype html>
<html lang="id">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap & Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/style-dashboard.css?v=<?= time(); ?>">

    <title>::. Administrator .::</title>
</head>

<body>
    <div class="d-flex" id="wrapper">

        <!-- Sidebar -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading">My<span>Admin</span></div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item <?= aktif('', $modul); ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="dashboard.php?modul=about&page=about-daftar" class="menu-item <?= aktif('about', $modul); ?>">
                    <i class="fas fa-address-card"></i> About
                </a>
                <a href="dashboard.php?modul=music&page=music-daftar" class="menu-item <?= aktif('music', $modul); ?>">
                    <i class="fas fa-music"></i> Music
                </a>
                <a href="dashboard.php?modul=ad-free&page=adfree-daftar" class="menu-item <?= aktif('ad-free', $modul); ?>">
                    <i class="fas fa-ad"></i> Ad-Free
                </a>
                <a href="dashboard.php?modul=privacy-policy&page=privacypolicy-daftar" class="menu-item <?= aktif('privacy-policy', $modul); ?>">
                    <i class="fas fa-shield-halved"></i> Privacy Policy
                </a>
                <a href="dashboard.php?modul=spotlight&page=spotlight-daftar" class="menu-item <?= aktif('spotlight', $modul); ?>">
                    <i class="fas fa-person-rays"></i> Spotlight
                </a>
                <a href="dashboard.php?modul=contact&page=contact-daftar" class="menu-item <?= aktif('contact', $modul); ?>">
                    <i class="fas fa-id-card-alt"></i> Contact
                </a>
                <a href="dashboard.php?modul=layout&page=layout-daftar" class="menu-item <?= aktif('layout', $modul); ?>">
                    <i class="fas fa-border-all"></i> Layout
                </a>
            </nav>
        </div>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">

            <nav class="topbar">
                <button type="button" class="btn-menu" id="menu-toggle" aria-label="Buka/tutup menu">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="dropdown">
                    <a class="nav-admin dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user"></i> Admin
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="dashboard.php?modul=profil&page=profil-saya">
                            <i class="fas fa-edit"></i> Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>

            <main class="content">
                <h2 class="page-title"><i class="fas <?= $ikon; ?>"></i> <?= htmlspecialchars($judul); ?></h2>
                <?php if ($halamanHilang !== ''): ?>
                <div class="alert alert-pink" role="alert">
                    <strong>Halaman tidak ditemukan.</strong>
                    File <code><?= htmlspecialchars($halamanHilang); ?></code> belum ada. Pastikan file tersebut ada di folder itu.
                </div>
                <?php endif; ?>
                <?php require($page); ?>
            </main>
            <!--END container-fluid-->

        </div>
        <!-- /#page-content-wrapper -->

    </div>
    <!-- /#wrapper -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/js/bootstrap.min.js"></script>

    <!-- Menu Toggle Script -->
    <script>
    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });

    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });
    </script>

</body>

</html>