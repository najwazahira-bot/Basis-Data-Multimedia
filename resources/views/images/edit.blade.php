@extends('layouts.app')

@section('title', 'Edit Foto | Rosette')

@section('content')
    <section class="page-heading">
        <div>
            <div class="eyebrow">Perbarui koleksi</div>
            <h1>Edit detail foto</h1>
            <p>Perbarui informasi atau pilih gambar pengganti untuk koleksi Anda.</p>
        </div>
    </section>

    <form class="content-panel form-layout" action="{{ route('images.update', $image) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-fields">
            <div class="field">
                <label for="name">Nama gambar</label>
                <input type="text" id="name" name="name" value="{{ old('name', $image->name) }}" required>
            </div>
            <div class="field">
                <label for="description">Deskripsi <span class="field-hint">(opsional)</span></label>
                <textarea id="description" name="description">{{ old('description', $image->description) }}</textarea>
            </div>
            <div class="form-actions">
                <button class="button-primary" type="submit">Simpan perubahan <span aria-hidden="true">→</span></button>
                <a class="button-secondary" href="{{ route('images.show', $image) }}">Batal</a>
            </div>
        </div>
        <div class="field">
            <label for="image">Gambar saat ini</label>
            <label class="upload-zone" for="image">
                <img class="is-visible" id="image-preview" src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}">
                <span class="upload-empty" id="image-empty" hidden>
                    <span class="upload-icon" aria-hidden="true">↥</span>
                    <strong>Pilih gambar pengganti</strong>
                    <span>JPG atau PNG, maksimal 2 MB</span>
                    <span class="upload-filename" id="image-filename"></span>
                </span>
            </label>
            <input class="file-input" type="file" id="image" name="image" accept="image/*" data-image-input data-preview="#image-preview" data-empty="#image-empty" data-filename="#image-filename">
            <span class="field-hint">Klik foto untuk memilih gambar pengganti. Kosongkan jika tidak ingin mengganti.</span>
        </div>
    </form>
@endsection