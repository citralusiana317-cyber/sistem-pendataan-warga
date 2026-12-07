<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_sistem_pendataan_rt_rw"
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>