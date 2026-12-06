@extends('layouts.app')

@section('title', 'Tambah Foto | Rosette')

@section('content')
    <section class="page-heading">
        <div>
            <div class="eyebrow">Koleksi baru</div>
            <h1>Tambahkan foto</h1>
            <p>Lengkapi detailnya, lalu lihat pratinjau gambar sebelum disimpan.</p>
        </div>
    </section>

    <form class="content-panel form-layout" action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-fields">
            <div class="field">
                <label for="name">Nama gambar</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Taman saat senja" required>
            </div>
            <div class="field">
                <label for="description">Deskripsi <span class="field-hint">(opsional)</span></label>
                <textarea id="description" name="description" placeholder="Tambahkan sedikit cerita tentang gambar ini">{{ old('description') }}</textarea>
            </div>
            <div class="form-actions">
                <button class="button-primary" type="submit">Simpan ke galeri <span aria-hidden="true">→</span></button>
                <a class="button-secondary" href="{{ route('images.index') }}">Batal</a>
            </div>
        </div>
        <div class="field">
            <label for="image">Pilih foto</label>
            <label class="upload-zone" for="image">
                <img id="image-preview" alt="Pratinjau foto yang dipilih">
                <span class="upload-empty" id="image-empty">
                    <span class="upload-icon" aria-hidden="true">↥</span>
                    <strong>Pilih gambar dari perangkat</strong>
                    <span>JPG atau PNG, maksimal 2 MB</span>
                    <span class="upload-filename" id="image-filename"></span>
                </span>
            </label>
            <input class="file-input" type="file" id="image" name="image" accept="image/*" required data-image-input data-preview="#image-preview" data-empty="#image-empty" data-filename="#image-filename">
            <span class="field-hint">Gambar akan tampil di sini sebelum Anda menyimpan.</span>
        </div>
    </form>
@endsection