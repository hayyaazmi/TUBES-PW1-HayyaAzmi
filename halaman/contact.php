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
    <title>contact</title>
    <link rel="stylesheet" href="../css/style-index.css?v=3">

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
</body>
</html>