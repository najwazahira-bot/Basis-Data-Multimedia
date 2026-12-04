<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Gambar</title>
    <style>
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body>
    <h1>Tambah Gambar</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="name">Nama gambar</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div style="margin-top: 12px;">
            <label for="description">Deskripsi</label><br>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <div style="margin-top: 12px;">
            <label for="image">Pilih file gambar</label><br>
            <input type="file" id="image" name="image" accept="image/*" required>
        </div>

        <div style="margin-top: 16px;">
            <button type="submit">Simpan Gambar</button>
            <a href="{{ route('images.index') }}">Kembali ke galeri</a>
        </div>
    </form>
</body>
</html>