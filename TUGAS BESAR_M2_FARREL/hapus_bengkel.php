<?php
require_once 'koneksi.php';

// Pastikan ID dikirim melalui URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validasi ID
if (!$id || $id < 1) {
    header('Location: bengkel.php?status=id_tidak_valid');
    exit;
}

// Hapus data berdasarkan ID bengkel
$query = "DELETE FROM bengkel_maintenance WHERE id_bengkel = ?";
$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    mysqli_close($conn);
    exit('Gagal menyiapkan query penghapusan.');
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $berhasil = mysqli_stmt_affected_rows($stmt) > 0;

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if ($berhasil) {
        header('Location: bengkel.php?status=hapus_berhasil');
    } else {
        header('Location: bengkel.php?status=data_tidak_ditemukan');
    }

    exit;
}

$error = mysqli_stmt_error($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

http_response_code(500);
exit('Gagal menghapus data bengkel: ' . htmlspecialchars($error));
?>