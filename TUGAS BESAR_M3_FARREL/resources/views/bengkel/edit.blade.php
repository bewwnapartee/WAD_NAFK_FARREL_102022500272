
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bengkel</title>
    <link rel="stylesheet" href="{{ asset('css/style_bengkel_maintenance.css') }}">

    <style>
        .form-card { max-width: 600px; margin: auto; }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font: inherit;
        }
        .form-action { display: flex; gap: 12px; margin-top: 24px; }
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            padding: 12px 20px;
            border-radius: 8px;
            background: #eee;
            color: #333;
            text-decoration: none;
        }
        .error { color: #dc2626; font-size: 13px; margin-top: 5px; }
        .alert {
            background: #fef2f2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
    </style>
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

        @if ($errors->any())
            <div class="alert">
                Periksa kembali data yang lu masukkan.
            </div>
        @endif

        <form action="{{ route('bengkel.update', $bengkel->id_bengkel) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_bengkel">Nama Bengkel</label>
                <input type="text" id="nama_bengkel" name="nama_bengkel"
                    value="{{ old('nama_bengkel', $bengkel->nama_bengkel) }}"
                    maxlength="100" required>
                @error('nama_bengkel')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi"
                    value="{{ old('lokasi', $bengkel->lokasi) }}" required>
                @error('lokasi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kontak">Kontak</label>
                <input type="tel" id="kontak" name="kontak"
                    value="{{ old('kontak', $bengkel->kontak) }}"
                    maxlength="20" required>
                @error('kontak')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="jenis_layanan">Jenis Layanan</label>
                <textarea id="jenis_layanan" name="jenis_layanan"
                    rows="4" maxlength="100" required>{{ old('jenis_layanan', $bengkel->jenis_layanan) }}</textarea>
                @error('jenis_layanan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-action">
                <button type="submit" class="btn-add">Simpan Perubahan</button>
                <a href="{{ route('bengkel.index') }}" class="btn-cancel">Batal</a>
            </div>
        </form>

    </div>
</main>

</body>
</html>
