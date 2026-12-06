<?php

class Auth
{
    public static function mulaiSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

public static function wajibLogin(): void
{
    self::mulaiSession();
    if (empty($_SESSION['login'])) {
        header("Location: login.php");
        exit();
    }
}

public static function wajibRole(array $boleh): void
{
    self::wajibLogin();
    $role = $_SESSION['role'] ?? '';
    if (!in_array($role, $boleh, true)) {
        http_response_code(403);
        exit("403 - Akses ditolak");
    }
}
}