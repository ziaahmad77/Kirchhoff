<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Perhitungan - Kalkulator Rangkaian Listrik</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/theme.css') }}">
</head>
<body>
<div class="wrap">

<div class="card">
    <span class="eyebrow">Hasil · {{ $jumlahLoop }} Loop</span>
    <h1>Hasil Analisis Rangkaian Listrik</h1>

    <h2>Diagram Rangkaian (Skematik Loop)</h2>
    <div id="diagramRangkaian"></div>

    <h2>Data Input</h2>
    <table>
        <tr><th>Matriks Resistansi (R)</th><th>Vektor Tegangan (V)</th></tr>
        <tr>
            <td>
                <table>
                    @foreach ($matriksR as $baris)
                        <tr>
                            @foreach ($baris as $nilai)
                                <td>{{ $nilai }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </td>
            <td>
                <table>
                    @foreach ($vektorV as $v)
                        <tr><td>{{ $v }}</td></tr>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>
</div>

<div class="card">
    <h2>Metode Eliminasi Gauss</h2>
    @if ($hasilGauss['error'])
        <div class="error-box">{{ $hasilGauss['error'] }}</div>
    @else
        <div class="solusi-box">
            <b>Hasil Arus Loop:</b><br>
            @foreach ($hasilGauss['solusi'] as $i => $nilai)
                I{{ $i + 1 }} = {{ round($nilai, 6) }} A &nbsp;
            @endforeach
        </div>
        <details>
            <summary>Lihat langkah eliminasi</summary>
            <ol>
                @foreach ($hasilGauss['langkah'] as $langkah)
                    <li>{{ $langkah }}</li>
                @endforeach
            </ol>
        </details>
    @endif
</div>

<div class="card">
    <h2>Metode Gauss-Seidel</h2>

    @if (!$hasilSeidel['dominan_diagonal'])
        <div class="warning-box">
            Peringatan: matriks tidak memenuhi syarat dominan diagonal. Gauss-Seidel mungkin tidak konvergen atau konvergen lambat.
        </div>
    @endif

    @if ($hasilSeidel['error'] && !$hasilSeidel['konvergen'])
        <div class="error-box">{{ $hasilSeidel['error'] }}</div>
    @endif

    @if ($hasilSeidel['solusi'])
        <div class="solusi-box">
            <b>Hasil Arus Loop (iterasi ke-{{ count($hasilSeidel['iterasi']) }}):</b><br>
            @foreach ($hasilSeidel['solusi'] as $i => $nilai)
                I{{ $i + 1 }} = {{ round($nilai, 6) }} A &nbsp;
            @endforeach
        </div>

        <h2>Tabel Iterasi</h2>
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

        <h2>Grafik Konvergensi</h2>
        <canvas id="grafikKonvergensi" height="100"></canvas>
    @endif
</div>

<div class="card">
    <a href="{{ route('rangkaian.index') }}" class="btn">Hitung Ulang</a>
    <a href="{{ route('rangkaian.riwayat') }}" class="btn btn-outline">Lihat Riwayat</a>

    <form action="{{ route('rangkaian.pdf') }}" method="POST" style="display:inline;">
        @csrf
        <input type="hidden" name="jumlah_loop" value="{{ $jumlahLoop }}">
        @foreach ($matriksR as $i => $baris)
            @foreach ($baris as $j => $nilai)
                <input type="hidden" name="matriks_r[{{ $i }}][{{ $j }}]" value="{{ $nilai }}">
            @endforeach
        @endforeach
        @foreach ($vektorV as $i => $v)
            <input type="hidden" name="vektor_v[{{ $i }}]" value="{{ $v }}">
        @endforeach
        <button type="submit" class="btn btn-outline">Download PDF</button>
    </form>
</div>

</div>

<script>
    function gambarDiagram(matriksR, vektorV, n) {
        const lebarBox = 120, tinggiBox = 80, jarak = 60;
        const lebarSvg = n * lebarBox + (n - 1) * jarak + 40;
        const tinggiSvg = 180;
        const accent = '#4cc9f0';

        let svg = `<svg width="${lebarSvg}" height="${tinggiSvg}" xmlns="http://www.w3.org/2000/svg" style="font-family:'JetBrains Mono',monospace;">`;

        for (let i = 0; i < n - 1; i++) {
            const rBersama = matriksR[i][i + 1];
            if (Math.abs(rBersama) > 0.0001) {
                const x1 = 20 + i * (lebarBox + jarak) + lebarBox;
                const x2 = 20 + (i + 1) * (lebarBox + jarak);
                const y = 40 + tinggiBox / 2;
                svg += `<line x1="${x1}" y1="${y}" x2="${x2}" y2="${y}" stroke="${accent}" stroke-width="2" stroke-dasharray="6 4">
                    <animate attributeName="stroke-dashoffset" from="20" to="0" dur="1s" repeatCount="indefinite"/>
                </line>`;
                svg += `<text x="${(x1 + x2) / 2}" y="${y - 8}" text-anchor="middle" font-size="12" fill="${accent}">R=${Math.abs(rBersama)}&#8486;</text>`;
            }
        }

        for (let i = 0; i < n; i++) {
            const x = 20 + i * (lebarBox + jarak);
            const y = 40;
            svg += `<rect x="${x}" y="${y}" width="${lebarBox}" height="${tinggiBox}" rx="8" fill="#0f1729" stroke="${accent}" stroke-width="1.5"/>`;
            svg += `<text x="${x + lebarBox / 2}" y="${y + 22}" text-anchor="middle" font-size="13" font-weight="bold" fill="${accent}">Loop ${i + 1}</text>`;
            svg += `<text x="${x + lebarBox / 2}" y="${y + 42}" text-anchor="middle" font-size="12" fill="#c7d3e8">R = ${matriksR[i][i]} &#8486;</text>`;
            svg += `<text x="${x + lebarBox / 2}" y="${y + 60}" text-anchor="middle" font-size="12" fill="#c7d3e8">V = ${vektorV[i]} V</text>`;
        }

        svg += '</svg>';
        document.getElementById('diagramRangkaian').innerHTML = svg;
    }

    const matriksRData = @json($matriksR);
    const vektorVData = @json($vektorV);
    gambarDiagram(matriksRData, vektorVData, {{ $jumlahLoop }});
</script>

@if ($hasilSeidel['solusi'])
<script>
    const dataIterasi = @json($hasilSeidel['iterasi']);
    const labels = dataIterasi.map(d => d.iterasi);
    const errorData = dataIterasi.map(d => d.error);

    Chart.defaults.color = '#7c8cad';
    Chart.defaults.borderColor = '#263652';

    new Chart(document.getElementById('grafikKonvergensi'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Error per Iterasi',
                data: errorData,
                borderColor: '#4cc9f0',
                backgroundColor: 'rgba(76, 201, 240, 0.12)',
                tension: 0.2,
                fill: true,
            }]
        },
        options: {
            scales: {
                y: {
                    type: 'logarithmic',
                    title: { display: true, text: 'Error (skala logaritmik)', color: '#7c8cad' }
                },
                x: {
                    title: { display: true, text: 'Iterasi ke-', color: '#7c8cad' }
                }
            }
        }
    });
</script>
@endif

</body>
</html>
