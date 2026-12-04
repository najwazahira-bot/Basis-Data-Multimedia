<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Gambar</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 32px auto; padding: 0 16px; }
        .error { padding: 12px; color: #842029; background: #f8d7da; margin: 16px 0; }
    </style>
</head>
<body>
    <h1>Cari Gambar Mirip</h1>

    @if (session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <p>
            <label for="query_image">Pilih gambar untuk dicari (JPG/JPEG/PNG, maks. 2 MB)</label><br>
            <input type="file" id="query_image" name="query_image" accept="image/jpeg,image/png" required>
        </p>
        <button type="submit">Cari Gambar</button>
        <a href="{{ route('images.index') }}">Kembali ke daftar</a>
    </form>
</body>
</html>