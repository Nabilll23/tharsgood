<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - THARSGOOD</title>
</head>
<body>
    <h1>Edit Produk</h1>

    <form action="{{ route('admin.products.update', $product) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Kategori</label><br>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Nama Produk</label><br>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}" required>

        <br><br>

        <label>Deskripsi</label><br>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <br><br>

        <label>Harga</label><br>
        <input type="number" name="price"
               value="{{ old('price', $product->price) }}" min="0" required>

        <br><br>

        <label>Stok</label><br>
        <input type="number" name="stock"
               value="{{ old('stock', $product->stock) }}" min="0" required>

        <br><br>

        <label>Gambar Produk</label><br>

        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" width="100">
        @endif

        <br>
        <input type="file" name="image" accept="image/*">

        <br><br>

        <button type="submit">Update Produk</button>
        <a href="{{ route('admin.products.index') }}">Kembali</a>
    </form>
</body>
</html>