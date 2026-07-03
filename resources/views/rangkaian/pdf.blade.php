<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        h2 { font-size: 14px; color: #2563eb; margin-top: 20px; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        table { border-collapse: collapse; width: 100%; margin-top: 8px; }
        table th, table td { border: 1px solid #999; padding: 5px 8px; text-align: center; font-size: 11px; }
        table th { background: #f0f4ff; }
        .solusi-box { background: #ecfdf5; border: 1px solid #10b981; padding: 10px; margin-top: 8px; }
        .footer { margin-top: 24px; font-size: 10px; color: #777; text-align: center; }
    </style>
</head>
<body>

<h1>Hasil Analisis Rangkaian Listrik ({{ $jumlahLoop }} Loop)</h1>
<p>Diekspor pada {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>

<h2>Data Input</h2>
<table>
    <tr><th colspan="{{ $jumlahLoop }}">Matriks Resistansi (R)</th></tr>
    @foreach ($matriksR as $baris)
        <tr>
            @foreach ($baris as $nilai)
                <td>{{ $nilai }}</td>
            @endforeach
        </tr>
    @endforeach
</table>

<table>
    <tr><th>Vektor Tegangan (V)</th></tr>
    @foreach ($vektorV as $v)
        <tr><td>{{ $v }}</td></tr>
    @endforeach
</table>

<h2>Metode Eliminasi Gauss</h2>
@if ($hasilGauss['error'])
    <p><b>Error:</b> {{ $hasilGauss['error'] }}</p>
@else
    <div class="solusi-box">
        <b>Hasil Arus Loop:</b><br>
        @foreach ($hasilGauss['solusi'] as $i => $nilai)
            I{{ $i + 1 }} = {{ round($nilai, 6) }} A &nbsp;
        @endforeach
    </div>
@endif

<h2>Metode Gauss-Seidel</h2>
@if ($hasilSeidel['solusi'])
    <div class="solusi-box">
        <b>Hasil Arus Loop (konvergen di iterasi ke-{{ count($hasilSeidel['iterasi']) }}):</b><br>
        @foreach ($hasilSeidel['solusi'] as $i => $nilai)
            I{{ $i + 1 }} = {{ round($nilai, 6) }} A &nbsp;
        @endforeach
    </div>

    <table>
        <tr>
            <th>Iterasi</th>
            @for ($i = 0; $i < $jumlahLoop; $i++)
                <th>I{{ $i + 1 }}</th>
            @endfor
            <th>Error</th>
        </tr>
        @foreach ($hasilSeidel['iterasi'] as $baris)
            <tr>
                <td>{{ $baris['iterasi'] }}</td>
                @foreach ($baris['nilai_x'] as $nilai)
                    <td>{{ round($nilai, 6) }}</td>
                @endforeach
                <td>{{ round($baris['error'], 8) }}</td>
            </tr>
        @endforeach
    </table>
@else
    <p><b>Error:</b> {{ $hasilSeidel['error'] }}</p>
@endif

<div class="footer">
    Dihasilkan otomatis oleh Kalkulator Analisis Rangkaian Listrik (SPL) - Metode Eliminasi Gauss &amp; Gauss-Seidel
</div>

</body>
</html>