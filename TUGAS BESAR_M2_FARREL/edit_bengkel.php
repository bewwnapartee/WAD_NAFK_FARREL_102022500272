<?php
require_once 'koneksi.php';

// Periksa ID bengkel
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: bengkel.php?status=id_tidak_valid');
    exit;
}

// Ambil data bengkel berdasarkan ID
$query = "SELECT * FROM bengkel_maintenance WHERE id_bengkel = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$bengkel = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Jika data tidak ditemukan
if (!$bengkel) {
    mysqli_close($conn);
    header('Location: bengkel.php?status=data_tidak_ditemukan');
    exit;
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bengkel</title>
    <link rel="stylesheet" href="rentalmobil.css">
</head>
<body>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Edit Bengkel</h1>
            <p>Ubah data bengkel mitra perawatan kendaraan</p>
        </div>
    </div>

    <div class="table-card form-card">

        <form action="proses_edit_bengkel.php" method="POST">

            <input
                type="hidden"
                name="id_bengkel"
                value="<?= (int) $bengkel['id_bengkel']; ?>"
            >

            <div class="form-group">
                <label for="nama_bengkel">Nama Bengkel</label>
                <input
                    type="text"
                    id="nama_bengkel"
                    name="nama_bengkel"
                    value="<?= htmlspecialchars($bengkel['nama_bengkel']); ?>"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi</label>
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    value="<?= htmlspecialchars($bengkel['lokasi']); ?>"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="kontak">Kontak</label>
                <input
                    type="tel"
                    id="kontak"
                    name="kontak"
                    value="<?= htmlspecialchars($bengkel['kontak']); ?>"
                    maxlength="20"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis_layanan">Jenis Layanan</label>
                <textarea
                    id="jenis_layanan"
                    name="jenis_layanan"
                    rows="4"
                    maxlength="255"
                    required
                ><?= htmlspecialchars($bengkel['jenis_layanan']); ?></textarea>
            </div>

            <div class="form-action">
                <button type="submit" class="btn-add">
                    Simpan Perubahan
                </button>

                <a href="bengkel.php" class="btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>

</main>

</body>
</html>