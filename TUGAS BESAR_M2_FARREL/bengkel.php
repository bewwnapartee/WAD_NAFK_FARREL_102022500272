<?php
include 'koneksi.php';

$query = "SELECT * FROM bengkel_maintenance ORDER BY id_bengkel ASC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Maintenance</title>
    <link rel="stylesheet" href="style_bengkel_maintenance.css">
</head>     
<body>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Bengkel Maintenance</h1>
            <p>Kelola data bengkel mitra perawatan kendaraan</p>
        </div>

        <a href="tambah_bengkel.php" class="btn-add">
            + Tambah Bengkel
        </a>
    </div>

    <div class="table-card">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Bengkel</th>
                    <th>Lokasi</th>
                    <th>Kontak</th>
                    <th>Jenis Layanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                ?>

                <tr>
                    <td><?= $no++; ?></td>

                    <td>
                        <strong>
                            <?= htmlspecialchars($row['nama_bengkel']); ?>
                        </strong>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['lokasi']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['kontak']); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['jenis_layanan']); ?>
                    </td>

                    <td>
                        <div class="action">
                            <a
                                class="btn-edit"
                                href="edit_bengkel.php?id=<?= (int) $row['id_bengkel']; ?>"
                            >
                                Edit
                            </a>

                            <a
                                class="btn-delete"
                                href="hapus_bengkel.php?id=<?= (int) $row['id_bengkel']; ?>"
                                onclick="return confirm('Yakin ingin menghapus data bengkel ini?')"
                            >
                                Hapus
                            </a>
                        </div>
                    </td>
                </tr>

                <?php
                    }
                } else {
                ?>

                <tr>
                    <td colspan="6" style="text-align: center;">
                        Belum ada data bengkel.
                    </td>
                </tr>

                <?php } ?>
            </tbody>
        </table>

    </div>

</main>

</body>
</html>