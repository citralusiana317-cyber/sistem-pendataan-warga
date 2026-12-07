<?php

session_start();
include "koneksi.php";


$query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM warga");
$data = mysqli_fetch_assoc($query);
$total_warga = $data['total'];


$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM warga WHERE jenis_kelamin='Laki-laki'"
);
$data = mysqli_fetch_assoc($query);
$laki = $data['total'];


$query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM warga WHERE jenis_kelamin='Perempuan'"
);
$data = mysqli_fetch_assoc($query);
$perempuan = $data['total'];


$query = mysqli_query(
    $conn,
    "SELECT COUNT(DISTINCT rt) AS total FROM warga"
);
$data = mysqli_fetch_assoc($query);
$total_rt = $data['total'];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Data Warga</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>



<aside class="sidebar">

    <h2>🏠 Data Warga</h2>

    <p>RT 01 / RW 02</p>

    <nav>

        <a href="dashboard.php" class="active">
            🏠 Dashboard
        </a>

        <a href="data_warga.php">
            👥 Data Warga
        </a>

        <a href="tambah_warga.php">
            ➕ Tambah Warga
        </a>

        <a href="logout.php">
            🚪 Logout
        </a>

    </nav>

</aside>




<main class="content">

    <div class="top">

        <div>
            <h1>Dashboard</h1>

            <p>
                Sistem Pendataan Warga RT 01 / RW 02
            </p>
        </div>

        <div class="admin">
    👤 Administrator
</div>

    </div>


    

    <section class="cards">

        <div class="card blue">

            <h3>Total Warga</h3>

            <h2>
                <?= $total_warga; ?>
            </h2>

        </div>


        <div class="card green">

            <h3>Laki-laki</h3>

            <h2>
                <?= $laki; ?>
            </h2>

        </div>


        <div class="card pink">

            <h3>Perempuan</h3>

            <h2>
                <?= $perempuan; ?>
            </h2>

        </div>


        <div class="card purple">

            <h3>Jumlah RT</h3>

            <h2>
                <?= $total_rt; ?>
            </h2>

        </div>

    </section>


    

    <section class="data-box">

        <div class="data-header">

            <h2>Data Warga Terbaru</h2>

            <a href="data_warga.php">
                Lihat Semua →
            </a>

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>RT</th>
                        <th>RW</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                $query = mysqli_query(
                    $conn,
                    "SELECT * FROM warga
                     ORDER BY id DESC
                     LIMIT 5"
                );

                $no = 1;

                while ($row = mysqli_fetch_assoc($query)):

                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($row['nik']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['jenis_kelamin']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['rt']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['rw']); ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>

</html>