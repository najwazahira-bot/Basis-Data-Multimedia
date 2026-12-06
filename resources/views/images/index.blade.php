@extends('layouts.app')

@section('title', 'Galeri Foto | Rosette')

@section('content')
    <section class="page-heading">
        <div>
            <div class="eyebrow">Koleksi visual</div>
            <h1>Galeri gambar</h1>
            <p>Kumpulan gambar tersimpan, dirapikan dalam satu ruang yang mudah dijelajahi.</p>
        </div>
        <div class="heading-actions">
            <form action="{{ route('images.reindex') }}" method="POST">
                @csrf
                <button class="button-secondary" type="submit"><span aria-hidden="true">↻</span> Reindex fitur</button>
            </form>
            <a class="button-primary" href="{{ route('images.create') }}"><span aria-hidden="true">+</span> Tambah foto</a>
        </div>
    </section>

    <div class="gallery-toolbar">
        <strong>{{ $images->count() }} foto tersimpan</strong>
        <a class="button-quiet" href="{{ route('images.search.form') }}"><span aria-hidden="true">⌕</span> Cari gambar serupa</a>
    </div>

    <section class="gallery-grid" aria-label="Koleksi gambar">
        @forelse ($images as $image)
            <article class="photo-card">
                <a class="photo-frame" href="{{ route('images.show', $image) }}">
                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" loading="lazy">
                </a>
                <div class="photo-meta">
                    <h2>{{ $image->name }}</h2>
                    <p>{{ $image->description ?: 'Belum ada deskripsi untuk gambar ini.' }}</p>
                </div>
                <div class="photo-footer">
                    <span class="feature-count">
                        @if (is_array($image->features))
                            {{ count($image->features) }} fitur
                        @else
                            Belum diindeks
                        @endif
                    </span>
                    <div class="card-actions">
                        <a class="button-quiet" href="{{ route('images.show', $image) }}">Detail</a>
                        <a class="button-quiet" href="{{ route('images.edit', $image) }}">Edit</a>
                        <form action="{{ route('images.destroy', $image) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus {{ $image->name }}">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <div class="empty-symbol" aria-hidden="true">✳</div>
                <h2>Belum ada foto di galeri</h2>
                <p>Tambahkan gambar pertama untuk mulai membangun koleksi visual Anda.</p>
                <a class="button-primary" href="{{ route('images.create') }}">Tambah foto pertama</a>
            </div>
        @endforelse
    </section>
@endsection