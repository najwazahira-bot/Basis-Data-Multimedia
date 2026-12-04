<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Gambar</title>
    <style>
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body>
    <h1>Edit Gambar</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('images.update', $image) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nama gambar</label><br>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $image->name) }}" required>
        </div>

        <div style="margin-top: 12px;">
            <label for="description">Deskripsi</label><br>
            <textarea id="description" name="description">{{ old('description', $image->description) }}</textarea>
        </div>

        <div style="margin-top: 12px;">
            <p>Gambar saat ini:</p>
            <img src="{{ asset('storage/' . $image->image_path) }}"
                 alt="{{ $image->name }}"
                 style="max-width: 300px; height: auto;">
        </div>

        <div style="margin-top: 12px;">
            <label for="image">Pilih gambar pengganti (opsional)</label><br>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <div style="margin-top: 16px;">
            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('images.index') }}">Kembali ke galeri</a>
        </div>
    </form>
</body>
</html>