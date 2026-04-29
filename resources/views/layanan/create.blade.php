<!DOCTYPE html>
<html>
<head>
    <title>Tambah Layanan</title>
</head>
<body>
    <h1>Tambah Layanan</h1>

    <form action="{{ route('layanan.store') }}" method="POST">
        @csrf

        <p>
            <label>Nama Layanan</label><br>
            <input type="text" name="nama">
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="cleaning">Cleaning</option>
                <option value="laundry">Laundry</option>
            </select>
        </p>

        <p>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi"></textarea>
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" name="harga">
        </p>

        <p>
            <label>Satuan</label><br>
            <input type="text" name="satuan" placeholder="contoh: per jam / per kg">
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('layanan.index') }}">Kembali</a>
    </form>
</body>
</html>