<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Gambar</title>
    <style>
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; max-width: 900px; margin: 32px auto; padding: 0 16px; }
        img { max-width: 500px; width: 100%; height: auto; }
        .card { border: 1px solid #ddd; padding: 18px; border-radius: 6px; }
        .feature-sample { overflow-wrap: anywhere; color: #b00050; }
        .button { display: inline-block; margin-top: 16px; padding: 8px 12px; background: #ddd; color: #222; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('storage/' . $image->image_path) }}"
             alt="{{ $image->name }}">

        <h1>{{ $image->name }}</h1>
        <p>{{ $image->description ?: 'Tidak ada deskripsi.' }}</p>
        <p>Lokasi file: <code>storage/{{ $image->image_path }}</code></p>

        @if (is_array($image->features))
            <p><strong>Jumlah fitur:</strong> {{ count($image->features) }}</p>
            <p><strong>10 fitur pertama:</strong></p>
            <code class="feature-sample">
                {{ implode(', ', array_slice($image->features, 0, 10)) }} …
            </code>
        @else
            <p style="color: #b00000">
                Fitur belum diekstrak. Kembali ke daftar, lalu klik “Reindex Fitur”.
            </p>
        @endif

        <p>
            <a class="button" href="{{ route('images.index') }}">Kembali ke daftar</a>
        </p>
    </div>
</body>
</html>