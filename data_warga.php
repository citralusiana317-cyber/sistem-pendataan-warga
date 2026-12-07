<?php

include "koneksi.php";

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Data Warga</title>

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

        <a href="data_warga.php" class="active">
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

            <h1>Data Warga</h1>

            <p>
                Daftar seluruh warga RT 01 / RW 02
            </p>

        </div>

        <a href="tambah_warga.php"
           class="btn-tambah">

            + Tambah Warga

        </a>

    </div>


    <section class="data-box">

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat Lahir</th>
                        <th>RT</th>
                        <th>RW</th>
                        <th>Pekerjaan</th>
                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                <?php

                $query = mysqli_query(
                    $conn,
                    "SELECT * FROM warga
                     ORDER BY id DESC"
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
                        <?= htmlspecialchars($row['tempat_lahir']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['rt']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['rw']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['pekerjaan']); ?>
                    </td>

                    <td class="aksi">

                        <a
                            href="edit_warga.php?id=<?= $row['id']; ?>"
                            class="btn-edit">
                            Edit
                        </a>

                        <a
                            href="hapus_warga.php?id=<?= $row['id']; ?>"
                            class="btn-hapus"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Hapus
                        </a>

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