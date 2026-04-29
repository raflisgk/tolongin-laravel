<!DOCTYPE html>
<html>
<head>
    <title>Data Layanan</title>
</head>
<body>
    <h1>Data Layanan</h1>

    <a href="{{ route('layanan.create') }}">Tambah Layanan</a>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Satuan</th>
            <th>Aksi</th>
        </tr>

        @forelse ($layanans as $layanan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $layanan->nama }}</td>
                <td>{{ $layanan->kategori }}</td>
                <td>{{ $layanan->deskripsi }}</td>
                <td>Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                <td>{{ $layanan->satuan }}</td>
                <td>
                    <a href="{{ route('layanan.edit', $layanan->id) }}">Edit</a>

                    <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus layanan ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Belum ada data layanan.</td>
            </tr>
        @endforelse
    </table>
</body>
</html>