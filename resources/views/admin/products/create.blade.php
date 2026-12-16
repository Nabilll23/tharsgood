<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - THARSGOOD</title>
</head>
<body>
    <h1>Tambah Produk</h1>

    <form action="{{ route('admin.products.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf

        <label>Kategori</label><br>
        <select name="category_id" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Nama Produk</label><br>
        <input type="text" name="name" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="description"></textarea>

        <br><br>

        <label>Harga</label><br>
        <input type="number" name="price" min="0" required>

        <br><br>

        <label>Stok</label><br>
        <input type="number" name="stock" min="0" required>

        <br><br>

        <label>Gambar Produk</label><br>
        <input type="file" name="image" accept="image/*">

        <br><br>

        <button type="submit">Simpan Produk</button>
        <a href="{{ route('admin.products.index') }}">Kembali</a>
    </form>
</body>
</html>