<?php

include "koneksi.php";

if (isset($_POST['simpan'])) {

    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $rt = $_POST['rt'];
    $rw = $_POST['rw'];
    $agama = $_POST['agama'];
    $status_perkawinan = $_POST['status_perkawinan'];
    $pendidikan = $_POST['pendidikan'];
    $pekerjaan = $_POST['pekerjaan'];
    $no_hp = $_POST['no_hp'];


    $query = mysqli_query(
        $conn,
        "INSERT INTO warga
        (
            nik,
            nama,
            jenis_kelamin,
            tempat_lahir,
            tanggal_lahir,
            alamat,
            rt,
            rw,
            agama,
            status_perkawinan,
            pendidikan,
            pekerjaan,
            no_hp
        )

        VALUES
        (
            '$nik',
            '$nama',
            '$jenis_kelamin',
            '$tempat_lahir',
            '$tanggal_lahir',
            '$alamat',
            '$rt',
            '$rw',
            '$agama',
            '$status_perkawinan',
            '$pendidikan',
            '$pekerjaan',
            '$no_hp'
        )"
    );


    if ($query) {

        header("Location: data_warga.php");
        exit;

    } else {

        echo "Data gagal ditambahkan: "
             . mysqli_error($conn);

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Tambah Warga</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<aside class="sidebar">

    <h2>🏠 Data Warga</h2>

    <p>RT 01 / RW 02</p>

    <nav>

        <a href="dashboard.php">
            🏠 Dashboard
        </a>

        <a href="data_warga.php">
            👥 Data Warga
        </a>

        <a href="tambah_warga.php" class="active">
            ➕ Tambah Warga
        </a>

        <a href="logout.php">
            🚪 Logout
        </a>

    </nav>

</aside>


<main class="content">

    <h1>Tambah Data Warga</h1>

    <p>Masukkan data warga baru</p>


    <form method="POST" class="form-box">

        <div class="form-grid">

            <div>
                <label>NIK</label>
                <input type="text" name="nik" required>
            </div>


            <div>
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>


            <div>
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin" required>

                    <option value="">-- Pilih --</option>

                    <option value="Laki-laki">
                        Laki-laki
                    </option>

                    <option value="Perempuan">
                        Perempuan
                    </option>

                </select>

            </div>


            <div>

                <label>Tempat Lahir</label>

                <input
                    type="text"
                    name="tempat_lahir"
                    required>

            </div>


            <div>

                <label>Tanggal Lahir</label>

                <input
                    type="date"
                    name="tanggal_lahir"
                    required>

            </div>


            <div>

                <label>RT</label>

                <input
                    type="text"
                    name="rt"
                    required>

            </div>


            <div>

                <label>RW</label>

                <input
                    type="text"
                    name="rw"
                    required>

            </div>


            <div>

                <label>Agama</label>

                <select name="agama">

                    <option value="">-- Pilih --</option>

                    <option>Islam</option>
                    <option>Kristen</option>
                    <option>Katolik</option>
                    <option>Hindu</option>
                    <option>Buddha</option>
                    <option>Konghucu</option>

                </select>

            </div>


            <div>

                <label>Status Perkawinan</label>

                <select name="status_perkawinan">

                    <option value="">-- Pilih --</option>

                    <option>Belum Kawin</option>
                    <option>Kawin</option>
                    <option>Cerai Hidup</option>
                    <option>Cerai Mati</option>

                </select>

            </div>


            <div>

                <label>Pendidikan</label>

                <input
                    type="text"
                    name="pendidikan">

            </div>


            <div>

                <label>Pekerjaan</label>

                <input
                    type="text"
                    name="pekerjaan">

            </div>


            <div>

                <label>No. HP</label>

                <input
                    type="text"
                    name="no_hp">

            </div>


            <div class="full">

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"></textarea>

            </div>

        </div>


        <button
            type="submit"
            name="simpan"
            class="btn-simpan">

            Simpan Data

        </button>


        <a href="data_warga.php"
           class="btn-kembali">

            Kembali

        </a>

    </form>

</main>

</body>

</html>