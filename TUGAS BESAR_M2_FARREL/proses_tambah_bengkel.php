<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_bengkel.php');
    exit;
}

// Ambil data dari form
$nama_bengkel = trim($_POST['nama_bengkel'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$kontak = trim($_POST['kontak'] ?? '');
$jenis_layanan = trim($_POST['jenis_layanan'] ?? '');

// Validasi input
if (
    $nama_bengkel === '' ||
    $lokasi === '' ||
    $kontak === '' ||
    $jenis_layanan === ''
) {
    echo "<script>
        alert('Semua kolom wajib diisi!');
        window.location.href = 'tambah_bengkel.php';
    </script>";
    exit;
}

// Simpan data ke database
$query = "INSERT INTO bengkel_maintenance
          (nama_bengkel, lokasi, kontak, jenis_layanan)
          VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $nama_bengkel,
    $lokasi,
    $kontak,
    $jenis_layanan
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header('Location: bengkel.php?status=tambah_berhasil');
    exit;
}

echo "Gagal menambahkan data bengkel: "
    . htmlspecialchars(mysqli_stmt_error($stmt));

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>