<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama'])) {
    $namaBersih = trim($_POST['nama']);
    if ($namaBersih !== '') {
        setcookie('nama_pengunjung', mb_substr($namaBersih, 0, 50), [
            'expires'  => time() + (30 * 24 * 3600),
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    header("Location: sapaan.php");
    exit();
}

$namaCookie = $_COOKIE['nama_pengunjung'] ?? null;
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Sapaan Pengunjung</title>
    </head>
    <body>
        <?php if ($namaCookie !== null && $namaCookie !== ''): ?>
            <p>Selamat datang kembali, <?= htmlspecialchars($namaCookie, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="nama" placeholder="Masukkan nama Anda" required>
            <button type="submit">Simpan Nama</button>
        </form>
    </body>
    </html>