
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bengkel</title>

    <link rel="stylesheet" href="{{ asset('css/style_bengkel_maintenance.css') }}">
</head>
<body>

<main class="container">

    <div class="page-header">
        <div>
            <h1>Data Bengkel</h1>
            <p>Daftar bengkel yang tersimpan di database.</p>
        </div>

        <a href="{{ route('bengkel.create') }}" class="btn-add">
            + Tambah Bengkel
        </a>
    </div>

    @if (session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px;
                    border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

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
                @forelse ($bengkels as $bengkel)
                    <tr>
                        <td>{{ $bengkel->id_bengkel }}</td>
                        <td><strong>{{ $bengkel->nama_bengkel }}</strong></td>
                        <td>{{ $bengkel->lokasi }}</td>
                        <td>{{ $bengkel->kontak }}</td>
                        <td>{{ $bengkel->jenis_layanan }}</td>
                        <td>
                            <div class="action">
                                <a
                                    href="{{ route('bengkel.edit', $bengkel->id_bengkel) }}"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('bengkel.destroy', $bengkel->id_bengkel) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data bengkel ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete"
                                            style="border: none; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#777;">
                            Belum ada data bengkel.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</main>

</body>
</html>
