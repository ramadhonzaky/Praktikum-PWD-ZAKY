<?php
require_once "auth/session.php";
$session = new Session();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Halo, <?php echo htmlspecialchars($session->login_user); ?>!</h2>
        <p class="text-center" style="margin-bottom: 18px;">Kamu berhasil login.</p>
        <form method="post">
            <button type="submit" name="logout">Logout</button>
        </form>
    </div>
</body>
</html>