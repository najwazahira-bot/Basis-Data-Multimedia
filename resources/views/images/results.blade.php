@extends('layouts.app')

@section('title', 'Hasil Pencarian | Rosette')

@section('content')
    <section class="page-heading">
        <div>
            <div class="eyebrow">Hasil pencarian visual</div>
            <h1>Gambar yang mirip</h1>
            <p>Hasil koleksi diurutkan berdasarkan kedekatan visual dengan foto referensi.</p>
        </div>
        <div class="heading-actions">
            <a class="button-secondary" href="{{ route('images.search.form') }}">Cari foto lain</a>
            <a class="button-primary" href="{{ route('images.index') }}">Kembali ke galeri</a>
        </div>
    </section>

    <div class="results-query">
        <img src="{{ $queryPreview }}" alt="Foto yang digunakan sebagai referensi">
        <div><strong>Foto referensi</strong><span>Dasar pencocokan untuk hasil di bawah</span></div>
    </div>

    <div class="gallery-toolbar"><strong>10 gambar paling mirip</strong><span>{{ count($results) }} hasil</span></div>
    <section class="results-grid" aria-label="Hasil pencarian">
        @forelse ($results as $result)
            <article class="result-card">
                <img src="{{ asset('storage/' . $result['image']->image_path) }}" alt="{{ $result['image']->name }}" loading="lazy">
                <div class="result-body">
                    <h2>{{ $result['image']->name }}</h2>
                    <p>{{ $result['image']->description ?: 'Tidak ada deskripsi.' }}</p>
                    <div class="result-score">
                        <span class="score-badge">{{ number_format($result['score'] * 100, 2) }}%</span>
                        <span class="similarity-label">{{ $result['label'] }}</span>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <div class="empty-symbol" aria-hidden="true">⌕</div>
                <h2>Belum ada hasil untuk ditampilkan</h2>
                <p>Belum ada gambar di database yang memiliki fitur.</p>
            </div>
        @endforelse
    </section>
@endsection