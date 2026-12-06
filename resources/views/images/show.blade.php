@extends('layouts.app')

@section('title', $image->name . ' | Rosette')

@section('content')
    <div class="eyebrow">Detail koleksi</div>
    <div class="content-panel detail-layout" style="margin-top: 14px">
        <img class="detail-image" src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}">
        <div class="detail-copy">
            <h1>{{ $image->name }}</h1>
            <p class="description">{{ $image->description ?: 'Tidak ada deskripsi.' }}</p>
            <div class="detail-stat">
                <strong>Status fitur</strong><br>
                @if (is_array($image->features))
                    {{ count($image->features) }} fitur berhasil diekstrak
                @else
                    Fitur belum diekstrak. Kembali ke galeri, lalu jalankan Reindex fitur.
                @endif
            </div>
            @if (is_array($image->features))
                <div class="detail-stat">
                    <strong>10 fitur pertama</strong>
                    <code class="feature-sample">{{ implode(', ', array_slice($image->features, 0, 10)) }} …</code>
                </div>
            @endif
            <div class="detail-actions">
                <a class="button-primary" href="{{ route('images.edit', $image) }}">Edit foto</a>
                <a class="button-secondary" href="{{ route('images.index') }}">Kembali ke galeri</a>
            </div>
        </div>
    </div>
@endsection