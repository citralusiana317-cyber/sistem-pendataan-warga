<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_prepare($conn,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($result);

    if ($data && $password == $data['password']) {

        $_SESSION['username'] = $data['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        header("Location: login.php?error=1");
        exit;
    }
}
?>