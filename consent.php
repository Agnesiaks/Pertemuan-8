<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['setuju'])) {
    setcookie('consent', '1', [
        'expires'   => time() + (365 * 24 * 3600),
        'path'      => '/',
        'samesite'  => 'Lax',
    ]);
    header("Location: consent.php");
    exit();
}

$sudahSetuju = (($_COOKIE['consent'] ?? '') === '1');
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <tittle>Banner Perseujuan</tittle>
    </head>
    <body>
        <h1>Halaman Utama</h1>

        <?php if (!$sudahSetuju): ?>
            <div style="position: fixed; bottom: 0; left: 0; right: 0; background: #222; color: #fff; padding: 16px;">
                <span>Situs ini menggunakan cookie untuk meningkatkan pengalaman Anda.</span>
                <form method="post" style="display: inline; margin-left: 12px;">
                    <button type="submit" name="setuju" value="1">Setuju</button>
        </form>
        </div>
        <?php endif; ?>
    </body>
</html>