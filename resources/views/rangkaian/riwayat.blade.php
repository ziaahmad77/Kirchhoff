<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Perhitungan - Kalkulator Rangkaian Listrik</title>
    <link rel="stylesheet" href="{{ asset('assets/theme.css') }}">
</head>
<body>
<div class="wrap">
    <div class="card">
        <span class="eyebrow">Log Perhitungan</span>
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

        <p><a href="{{ route('rangkaian.index') }}" class="btn-kembali">&larr; Kembali ke halaman utama</a></p>
    </div>
</div>
</body>
</html>
