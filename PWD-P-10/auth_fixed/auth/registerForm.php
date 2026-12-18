<?php
require_once "Register.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reg = new Register();
    $reg->register();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="card">
        <h2>Register</h2>
        <form action="" method="post">
            <p>
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>
            </p>
            <p>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </p>
            <p>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </p>
            <button type="submit" name="register">Register</button>
        </form>
        <p class="text-center">Sudah punya akun? <a href="loginForm.php">Login</a></p>
    </div>
</body>
</html>