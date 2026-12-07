<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Halaman tidak ditemukan — Terraqua</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-surface-white text-ink">
    <header class="border-b border-line">
        <div class="mx-auto max-w-[80rem] px-5 py-5 sm:px-8 lg:px-12">
            <a href="{{ url('/') }}" class="font-display text-xl font-bold tracking-[0.18em] text-brand-primary" aria-label="Terraqua — beranda">TERRAQUA</a>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-2xl flex-1 flex-col justify-center px-5 py-20 sm:px-8">
        <p class="font-display text-6xl font-bold text-brand-primary">404</p>
        <h1 class="mt-4 font-display text-3xl font-bold text-brand-navy">Halaman tidak ditemukan</h1>
        <p class="mt-3 text-base leading-relaxed text-ink-muted">
            Alamat yang Anda buka tidak tersedia atau kontennya belum diterbitkan.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ url('/') }}" class="btn-primary">Kembali ke beranda</a>
            <a href="{{ url('/contact') }}" class="btn-secondary">Halaman kontak</a>
        </div>
    </main>

    <footer class="border-t border-line">
        <div class="mx-auto max-w-[80rem] px-5 py-6 text-xs text-ink-muted sm:px-8 lg:px-12">
            &copy; {{ date('Y') }} Terraqua. Seluruh hak dilindungi.
        </div>
    </footer>
</body>
</html>
