<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff8f8">
    <title>Galeri Visual</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="site-shell">
        <header class="topbar">
            <a class="brand" href="{{ route('images.index') }}" aria-label="Najwa Zahira Lubis, beranda">
                <span class="brand-mark" aria-hidden="true">n</span>
                <span class="brand-copy"><strong>Najwa Zahira Lubis</strong><small>2405191107</small></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('images.index') }}" class="{{ request()->routeIs('images.index') ? 'active' : '' }}">Galeri</a>
                <a href="{{ route('images.search.form') }}" class="{{ request()->routeIs('images.search*') ? 'active' : '' }}">Temukan kemiripan</a>
            </nav>
            <a class="nav-add" href="{{ route('images.create') }}"><span aria-hidden="true">+</span> Tambah foto</a>
        </header>

        <main class="page-content">
            @if (session('success'))
                <div class="notice notice-success" role="status"><span class="notice-icon">✓</span>{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="notice notice-error" role="alert"><span class="notice-icon">!</span>{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice notice-error" role="alert">
                    <span class="notice-icon">!</span>
                    <div>@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="site-footer"><span>ROSETTE <i>•</i> VISUAL ARCHIVE</span><span>Ruang kecil untuk gambar yang berarti.</span></footer>
    </div>
    <script>
        document.querySelectorAll('[data-image-input]').forEach((input) => {
            input.addEventListener('change', () => {
                const preview = document.querySelector(input.dataset.preview);
                const file = input.files && input.files[0];
                if (!preview || !file) return;
                preview.src = URL.createObjectURL(file);
                preview.classList.add('is-visible');
                const emptyState = document.querySelector(input.dataset.empty);
                if (emptyState) emptyState.hidden = true;
                const fileName = document.querySelector(input.dataset.filename);
                if (fileName) fileName.textContent = file.name;
            });
        });
    </script>
</body>
</html>
