<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Data Warga</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<div class="login-box">

    <h1>Data Warga</h1>
    <p>RT 01 / RW 02</p>

    <?php
    if (isset($_GET['error'])) {
        echo '<div class="error">Username atau password salah!</div>';
    }
    ?>

    <form action="proses_login.php" method="POST">

        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>