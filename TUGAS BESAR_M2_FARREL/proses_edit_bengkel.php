<?php
require_once 'koneksi.php';

// Pastikan form dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: bengkel.php');
    exit;
}

// Ambil dan validasi ID
$id = filter_input(
    INPUT_POST,
    'id_bengkel',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    header('Location: bengkel.php?status=id_tidak_valid');
    exit;
}

// Ambil data dari form
$nama_bengkel = trim($_POST['nama_bengkel'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$kontak = trim($_POST['kontak'] ?? '');
$jenis_layanan = trim($_POST['jenis_layanan'] ?? '');

// Validasi input kosong
if (
    $nama_bengkel === '' ||
    $lokasi === '' ||
    $kontak === '' ||
    $jenis_layanan === ''
) {
    exit('Semua kolom wajib diisi.');
}

// Query update menggunakan prepared statement
$query = "UPDATE bengkel_maintenance
          SET nama_bengkel = ?,
              lokasi = ?,
              kontak = ?,
              jenis_layanan = ?
          WHERE id_bengkel = ?";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    exit('Gagal menyiapkan query: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssi",
    $nama_bengkel,
    $lokasi,
    $kontak,
    $jenis_layanan,
    $id
);

// Jalankan update
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header('Location: bengkel.php?status=edit_berhasil');
    exit;
}

$error = mysqli_stmt_error($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

exit('Gagal mengubah data bengkel: ' . htmlspecialchars($error));
?>