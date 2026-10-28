<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bengkel</title>
    <link rel="stylesheet" href="rentalmobil.css">
</head>
<body>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Tambah Bengkel</h1>
            <p>Tambahkan data bengkel mitra perawatan kendaraan</p>
        </div>
    </div>

    <div class="table-card form-card">

        <form action="proses_tambah_bengkel.php" method="POST">

            <div class="form-group">
                <label for="nama_bengkel">Nama Bengkel</label>
                <input
                    type="text"
                    id="nama_bengkel"
                    name="nama_bengkel"
                    placeholder="Masukkan nama bengkel"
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
                    placeholder="Masukkan lokasi bengkel"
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
                    placeholder="Contoh: 081234567890"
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
                    placeholder="Contoh: Mesin, Rem, AC"
                    required
                ></textarea>
            </div>

            <div class="form-action">
                <button type="submit" class="btn-add">
                    Simpan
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
