<?php
session_start();

$produk = [
    1 => ['nama' => 'Buku PHP Dasar', 'harga' => 75000],
    2 => ['nama' => 'Keyboard Mechanical', 'harga' => 35000],
    3 => ['nama' => 'Mouse Wireless', 'harga' =>125000],
];

$_SESSION['cart'] = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['produk_id'])) {
    $id = (int) $_POST['produk_id'];
    $qty = max(1, (int) ($_POST['qty'] ?? 1));
    if (isset($produk[$id])) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;
    }
    header("Location: cart.php");
    exit();
}

$totalHarga = 0;
?>
 <!DOCTYPE html>
 <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Keranjang Belanja</title>
    </head>
    <body>
        <h2>Isi Keranjang</h2>
        <?php if (empty($_SESSION['cart'])): ?>
            <p>Keranjang masih kosong</p>
            <?php else: ?>
                <table border="1" cellpaddings="8" cellspacing="0">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                    <?php foreach ($_SESSION['cart'] as $id => $jumlah): ?>
                        <?php
                        if (!isset($produk[$id])) continue;
                        $jumlah = (int) $jumlah;
                        $subtotal = $produk[$id]['harga'] * $jumlah;
                        $totalHarga += $subtotal;
                        ?>
                        <tr>
                            <td><?+ htmlspecialchars($produk[$id]['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>Rp <?= number_format($produk[$id]['harga'], 0, ',', '.') ?></td>
                            <td><?= $jumlah ?></td>
                            <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="3"><strong>Total Harga</strong></td>4
                            <td><strong>Rp <?= number_format($totalHarga, 0, ',', '.') ?></strong></td>
                        </tr>
                </table>
            <?php endif; ?>
    </body>
 </html>