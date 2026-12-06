<?php
session_start();
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username !== 'admin' || $password !== '123') {
    $_SESSION['flash'] = 'Username atau password salah.';
    header('Location: Login.php');
    exit();
}

session_regenerate_id(true);
$_SESSION['login'] = true;
$_SESSION['user'] = $username;
header("Location: dashboard.php");
exit();