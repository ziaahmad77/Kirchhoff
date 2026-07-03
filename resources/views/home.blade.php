<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Analisis Rangkaian Listrik - SPL</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 60px auto; padding: 0 20px; background: #f5f5f5; }
        .card { background: #fff; border-radius: 8px; padding: 32px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); text-align: center; }
        h1 { font-size: 24px; margin-bottom: 8px; }
        .subjudul { color: #666; font-size: 14px; margin-bottom: 28px; }
        .menu { display: flex; flex-direction: column; gap: 12px; }
        .menu-item { display: block; text-decoration: none; padding: 18px; border-radius: 8px; border: 1px solid #ddd; text-align: left; transition: 0.15s; }
        .menu-item:hover { border-color: #2563eb; background: #eff6ff; }
        .menu-item .judul { font-size: 16px; font-weight: bold; color: #1e293b; }
        .menu-item .deskripsi { font-size: 13px; color: #666; margin-top: 4px; }
        .menu-item.utama { background: #2563eb; border-color: #2563eb; }
        .menu-item.utama .judul, .menu-item.utama .deskripsi { color: #fff; }
        .footer { margin-top: 24px; font-size: 12px; color: #999; }
    </style>
</head>
<body>

<div class="card">
    <h1>Kalkulator Analisis Rangkaian Listrik</h1>
    <p class="subjudul">Penyelesaian Sistem Persamaan Linier (SPL) dengan metode Eliminasi Gauss &amp; Gauss-Seidel</p>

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

    <p class="footer">Tugas Akhir Komputasi Numerik - Sistem Persamaan Linier Serentak</p>
</div>

</body>
</html>