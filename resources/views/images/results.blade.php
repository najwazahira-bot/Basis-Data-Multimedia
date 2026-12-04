<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Pencarian</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1100px; margin: 32px auto; padding: 0 16px; }
        .query img { width: 180px; max-height: 180px; object-fit: contain; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 16px; margin-top: 20px; }
        .card { border: 1px solid #ccc; border-radius: 6px; padding: 12px; }
        .card img { width: 100%; height: 150px; object-fit: cover; }
    </style>
</head>
<body>
    <h1>Hasil Pencarian Gambar</h1>

    <p><a href="{{ route('images.search.form') }}">Cari gambar lain</a> |
       <a href="{{ route('images.index') }}">Kembali ke daftar</a></p>

    <div class="query">
        <h2>Gambar yang dicari</h2>
        <img src="{{ $queryPreview }}" alt="Gambar query">
    </div>

    <h2>10 gambar paling mirip</h2>

    <div class="grid">
        @forelse ($results as $result)
            <div class="card">
                <img src="{{ asset('storage/' . $result['image']->image_path) }}"
                     alt="{{ $result['image']->name }}">
                <h3>{{ $result['image']->name }}</h3>
                <p>{{ $result['image']->description }}</p>
                <p>Skor: {{ number_format($result['score'] * 100, 2) }}%</p>
                <p>{{ $result['label'] }}</p>
            </div>
        @empty
            <p>Belum ada gambar di database yang memiliki fitur.</p>
        @endforelse
    </div>
</body>
</html>