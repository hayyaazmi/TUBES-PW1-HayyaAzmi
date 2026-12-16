<?php
session_start();
$errorLogin = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.2/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style-login.css?v=<?= time(); ?>">

    <title>photobooth-io - Login Administrator</title>
</head>

<body>
    <?php
    // $password = '0000';
    // echo password_hash($password, PASSWORD_DEFAULT);
    ?>

    <div class="login-wrapper">

        <div class="login-container">

            <div class="login-card">

                <!-- Login Header -->
                <div class="text-center">

                    <div class="login-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="logo">
                        photobooth<span>-io</span>
                    </div>

                    <h1 class="login-title">
                        Login Administrator
                    </h1>

                    <p class="login-description">
                        Silakan masuk untuk mengelola website Anda.
                    </p>

                </div>

                <?php if ($errorLogin !== ''): ?>
                    <div class="alert alert-danger py-2 px-3 mb-3" role="alert" style="border-radius: 12px; font-size: 0.88rem;">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <?= htmlspecialchars($errorLogin); ?>
                    </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form action="proses-login.php" method="post">

                    <!-- Email -->
                    <div class="form-group">

                        <label for="email">Email</label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-envelope"></i>
                                </span>
                            </div>

                            <input type="email" name="email" id="email" class="form-control"
                                placeholder="Masukkan email" autocomplete="username" required autofocus>

                        </div>

                    </div>

                    <!-- Password -->
                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input type="password" name="password" id="password" class="form-control has-toggle"
                                placeholder="Masukkan password" autocomplete="current-password" required>

                            <button type="button" class="toggle-pass" id="togglePass"
                                aria-label="Tampilkan password">
                                <i class="far fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    <!-- Tombol Login -->
                    <button type="submit" name="login" class="btn btn-login btn-block">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk
                    </button>

                    <!-- Reset Form -->
                    <button type="reset" name="batal" class="btn btn-reset btn-block mt-2">
                        <i class="fas fa-undo mr-1"></i>
                        Reset Form
                    </button>

                </form>

                <!-- Kembali ke Beranda -->
                <div class="back-home">

                    <a href="../index.php">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali ke Beranda
                    </a>

                </div>

            </div>

            <!-- Copyright -->
            <div class="copyright">
                &copy; <?= date('Y'); ?> photobooth-io.
                All Rights Reserved.
            </div>

        </div>

    </div>

    <script>
        const inputPass = document.getElementById('password');
        const tombol = document.getElementById('togglePass');

        tombol.addEventListener('click', () => {
            const tersembunyi = inputPass.type === 'password';
            inputPass.type = tersembunyi ? 'text' : 'password';
            tombol.innerHTML = tersembunyi
                ? '<i class="far fa-eye-slash"></i>'
                : '<i class="far fa-eye"></i>';
        });
    </script>

</body>

</html>