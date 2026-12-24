<?php
session_start();
require_once('../model/Auth.php');

$auth = new Auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $login = $auth->login($email, $password);

    if ($login) {
        $_SESSION['login'] = true;
        header('location: dashboard.php');
        exit;
    } else {
        $_SESSION['login_error'] = 'Email atau password salah.';
        header('location: login.php');
        exit;
    }
} else {
    header('location: login.php');
    exit;
}