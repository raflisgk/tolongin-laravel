<!DOCTYPE html>
<html>
<head>
    <title>Edit Layanan</title>
</head>
<body>
    <h1>Edit Layanan</h1>

    <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Nama Layanan</label><br>
            <input type="text" name="nama" value="{{ $layanan->nama }}">
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori">
                <option value="cleaning" {{ $layanan->kategori == 'cleaning' ? 'selected' : '' }}>Cleaning</option>
                <option value="laundry" {{ $layanan->kategori == 'laundry' ? 'selected' : '' }}>Laundry</option>
            </select>
        </p>

        <p>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi">{{ $layanan->deskripsi }}</textarea>
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" name="harga" value="{{ $layanan->harga }}">
        </p>

        <p>
            <label>Satuan</label><br>
            <input type="text" name="satuan" value="{{ $layanan->satuan }}">
        </p>

        <button type="submit">Update</button>
        <a href="{{ route('layanan.index') }}">Kembali</a>
    </form>
</body>
</html>