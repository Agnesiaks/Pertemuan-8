<?php
$expire30Hari = time() + (30 * 24 * 3600);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_post['reset'])) {
        setcookie('tema', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
    } elseif (isset($_POST['tema']) && in_array($_POST['tema'], ['terang', 'gelap'], true)) {
        setcookie('tema', $$_POST['tema'], [
            'expires'  => $expire30Hari,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
    }
    header("Location: tema.php");
    exit();
}

$tema = (isset($_COOKIE['tema']) && in_array($_COOKIE['tema'],['terang', 'gelap'], true))
? $_COOKIE['tema']
: 'terang';

$bg = $tema === 'gelap' ? '#1e1e1e' : '#ffffff';
$fg = $tema === 'gelap' ? '#f5f5f5' : '#111111';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Pilihan Tema</title>
        <style>
            body { background-color: <?= $bg ?>; color: <? $fg ?>; fot=family: sans-serif; }
        </style>
    </head>
    <body>
        <h2>Tema Aktif: <?= htmlspecialchars($tema, ENT_QUOTES, 'UTF-8') ?></h2>
        <form method="post">
        <label><input type="radio" name="tema" value="terang" <? $tema === 'terang' ? 'checked' : '' ?>> Terang</label>
        <label><input type="radio" name="tema" value="gelap" <? $tema === 'gelap' ? 'checked' : '' ?>> Gelap</label>
        <button type="submit">Simpan</button>
        <button type="submit" name="reset" value="1">Reset</button>
      </form>
    </body>
</html>
