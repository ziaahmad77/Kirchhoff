<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator Analisis Rangkaian Listrik - SPL</title>
    <link rel="stylesheet" href="{{ asset('assets/theme.css') }}">
</head>
<body>
<div class="wrap">
    <div class="card">
        <span class="eyebrow">Sistem Persamaan Linier · Loop Listrik</span>
        <h1>Kalkulator Analisis Rangkaian Listrik</h1>
        <p>Penyelesaian Sistem Persamaan Linier (SPL) dengan metode Eliminasi Gauss &amp; Gauss-Seidel</p>

        <div class="menu">
            <a href="{{ route('rangkaian.index') }}" class="menu-item utama">
                <div class="judul">Hitung Rangkaian Baru</div>
                <div class="deskripsi">Input matriks resistansi dan tegangan, lalu hitung arus tiap loop</div>
            </a>

            <a href="{{ route('rangkaian.riwayat') }}" class="menu-item">
                <div class="judul">Riwayat Perhitungan</div>
                <div class="deskripsi">Lihat kembali semua perhitungan yang pernah dilakukan</div>
            </a>
        </div>

        <p class="footer">Tugas Akhir Komputasi Numerik — Sistem Persamaan Linier Serentak</p>
    </div>
</div>
</body>
</html>
