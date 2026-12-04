<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Gambar</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1100px;
            margin: 32px auto;
            padding: 0 16px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; vertical-align: top; }
        th { background: #f3f3f3; }
        img { width: 100px; height: 75px; object-fit: cover; }
        .message { margin: 12px 0; padding: 10px; background: #e8f5e9; }
        .message.error { background: #ffebee; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .actions form { margin: 0; }
        button, .button { padding: 7px 10px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Daftar Gambar</h1>

    @if (session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="message error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="actions">
        <form action="{{ route('images.reindex') }}" method="POST">
            @csrf
            <button type="submit">Reindex Fitur</button>
        </form>

        <a class="button" href="{{ route('images.create') }}">+ Tambah Gambar</a>
        <a class="button" href="{{ route('images.search.form') }}">Cari Gambar</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Status Fitur</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($images as $image)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $image->name }}">
                    </td>
                    <td>{{ $image->name }}</td>
                    <td>{{ $image->description }}</td>
                    <td>
                        @if (is_array($image->features))
                            {{ count($image->features) }} fitur
                        @else
                            Belum ada
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('images.show', $image) }}">Detail</a>
                            <a href="{{ route('images.edit', $image) }}">Edit</a>

                            <form action="{{ route('images.destroy', $image) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada gambar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>