<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori - THARSGOOD</title>
</head>
<body>
    <h1>Tambah Kategori</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <label>Nama Kategori</label><br>
        <input type="text" name="name" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="description"></textarea>

        <br><br>

        <button type="submit">Simpan Kategori</button>
        <a href="{{ route('admin.categories.index') }}">Kembali</a>
    </form>
</body>
</html>