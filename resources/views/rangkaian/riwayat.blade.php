<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Perhitungan - Kalkulator Rangkaian Listrik</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        h1 { font-size: 22px; }
        table { border-collapse: collapse; width: 100%; margin-top: 12px; font-size: 14px; }
        table th, table td { border: 1px solid #ddd; padding: 8px 10px; text-align: center; }
        table th { background: #f0f4ff; }
        .btn { display: inline-block; background: #2563eb; color: #fff; text-decoration: none; padding: 6px 14px; border-radius: 5px; font-size: 13px; }
        .btn:hover { background: #1e40af; }
        .btn-kembali { display: inline-block; margin-top: 16px; color: #2563eb; text-decoration: none; }
        .kosong { text-align: center; color: #777; padding: 30px 0; }
        .pagination { margin-top: 16px; }
    </style>
</head>
<body>

<div class="card">
    <h1>Riwayat Perhitungan</h1>

    @if ($data->isEmpty())
        <p class="kosong">Belum ada riwayat perhitungan. Coba hitung sesuatu di halaman utama dulu.</p>
    @else
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Jumlah Loop</th>
                <th>Hasil Arus (Gauss)</th>
                <th>Aksi</th>
            </tr>
            @foreach ($data as $riwayat)
                <tr>
                    <td>{{ $riwayat->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ $riwayat->jumlah_loop }}</td>
                    <td>
                        @if ($riwayat->hasil_gauss['solusi'])
                            @foreach ($riwayat->hasil_gauss['solusi'] as $i => $nilai)
                                I{{ $i + 1 }}={{ round($nilai, 3) }} &nbsp;
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('rangkaian.riwayat.detail', $riwayat->id) }}" class="btn">Lihat Detail</a>
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="pagination">
            {{ $data->links() }}
        </div>
    @endif

    <a href="{{ route('rangkaian.index') }}" class="btn-kembali">&larr; Kembali ke halaman utama</a>
</div>

</body>
</html>