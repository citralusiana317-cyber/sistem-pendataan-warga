<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    die("ID warga tidak ditemukan.");
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM warga WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data warga tidak ditemukan.");
}

if (isset($_POST['update'])) {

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

    $sql = "UPDATE warga SET
        nik='$nik',
        nama='$nama',
        jenis_kelamin='$jenis_kelamin',
        tempat_lahir='$tempat_lahir',
        tanggal_lahir='$tanggal_lahir',
        alamat='$alamat',
        rt='$rt',
        rw='$rw',
        agama='$agama',
        status_perkawinan='$status_perkawinan',
        pendidikan='$pendidikan',
        pekerjaan='$pekerjaan',
        no_hp='$no_hp'
        WHERE id='$id'";

    mysqli_query($conn, $sql);

    header("Location: data_warga.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Warga</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>Data Warga</h2>
    <p>RT 01 / RW 02</p>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="data_warga.php" class="active">Data Warga</a>
        <a href="tambah_warga.php">Tambah Warga</a>
    </nav>
</div>

<div class="content">

    <h1>Edit Data Warga</h1>
    <p>Perbarui data warga</p>

    <div class="form-box">

        <form method="POST">

            <div class="form-grid">

                <div>
                    <label>NIK</label>
                    <input type="text" name="nik"
                           value="<?php echo $data['nik']; ?>" required>
                </div>

                <div>
                    <label>Nama</label>
                    <input type="text" name="nama"
                           value="<?php echo $data['nama']; ?>" required>
                </div>

                <div>
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-laki"
                            <?php if ($data['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            <?php if ($data['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div>
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir"
                           value="<?php echo $data['tempat_lahir']; ?>">
                </div>

                <div>
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                           value="<?php echo $data['tanggal_lahir']; ?>">
                </div>

                <div>
                    <label>RT</label>
                    <input type="text" name="rt"
                           value="<?php echo $data['rt']; ?>">
                </div>

                <div>
                    <label>RW</label>
                    <input type="text" name="rw"
                           value="<?php echo $data['rw']; ?>">
                </div>

                <div>
                    <label>Agama</label>
                    <input type="text" name="agama"
                           value="<?php echo $data['agama']; ?>">
                </div>

                <div>
                    <label>Status Perkawinan</label>
                    <input type="text" name="status_perkawinan"
                           value="<?php echo $data['status_perkawinan']; ?>">
                </div>

                <div>
                    <label>Pendidikan</label>
                    <input type="text" name="pendidikan"
                           value="<?php echo $data['pendidikan']; ?>">
                </div>

                <div>
                    <label>Pekerjaan</label>
                    <input type="text" name="pekerjaan"
                           value="<?php echo $data['pekerjaan']; ?>">
                </div>

                <div>
                    <label>No. HP</label>
                    <input type="text" name="no_hp"
                           value="<?php echo $data['no_hp']; ?>">
                </div>

                <div class="full">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="4"><?php echo $data['alamat']; ?></textarea>
                </div>

            </div>

            <br>

            <button type="submit" name="update" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="data_warga.php" class="btn-kembali">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>