@extends('layouts.app')

@section('title', 'Temukan Kemiripan | Rosette')

@section('content')
    <section class="page-heading">
        <div>
            <div class="eyebrow">Pencarian visual</div>
            <h1>Temukan kemiripan</h1>
            <p>Masukkan foto referensi dan jelajahi gambar serupa di dalam koleksi.</p>
        </div>
    </section>

    <form class="content-panel search-panel" action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-fields">
            <div class="field">
                <label for="query_image">Foto referensi</label>
                <span class="field-hint">Pilih JPG atau PNG dengan ukuran maksimal 2 MB.</span>
                <label class="upload-zone" for="query_image">
                    <img id="query-preview" alt="Pratinjau foto pencarian">
                    <span class="upload-empty" id="query-empty">
                        <span class="upload-icon" aria-hidden="true">⌕</span>
                        <strong>Pilih foto untuk dicari</strong>
                        <span>Pratinjau akan muncul setelah gambar dipilih</span>
                        <span class="upload-filename" id="query-filename"></span>
                    </span>
                </label>
                <input class="file-input" type="file" id="query_image" name="query_image" accept="image/jpeg,image/png" required data-image-input data-preview="#query-preview" data-empty="#query-empty" data-filename="#query-filename">
            </div>
            <div class="form-actions">
                <button class="button-primary" type="submit">Cari gambar serupa <span aria-hidden="true">→</span></button>
                <a class="button-secondary" href="{{ route('images.index') }}">Kembali ke galeri</a>
            </div>
        </div>
        <div class="search-art" aria-hidden="true"><span class="search-art-mark">⌕</span></div>
    </form>
@endsection