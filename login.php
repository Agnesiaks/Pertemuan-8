<?php
session_start();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="id">
    <head><meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <?php if($flash !== null): ?>
        <p style="color: red;"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></P>
        <?php endif; ?>

        <form action="proses_login.php" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
</body>
</html>