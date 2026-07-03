<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan - Kalkulator Rangkaian Listrik</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { font-size: 22px; }
        h2 { font-size: 17px; color: #2563eb; border-bottom: 1px solid #eee; padding-bottom: 6px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; font-size: 14px; }
        table th, table td { border: 1px solid #ddd; padding: 6px 10px; text-align: center; }
        table th { background: #f0f4ff; }
        .solusi-box { background: #ecfdf5; border: 1px solid #10b981; border-radius: 6px; padding: 14px; margin-top: 10px; }
        .error-box { background: #fef2f2; border: 1px solid #ef4444; border-radius: 6px; padding: 14px; margin-top: 10px; color: #b91c1c; }
        .warning-box { background: #fffbeb; border: 1px solid #f59e0b; border-radius: 6px; padding: 10px; margin-top: 10px; font-size: 13px; }
        .btn { display: inline-block; background: #2563eb; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 5px; font-size: 14px; margin-top: 16px; margin-right: 8px; border: none; cursor: pointer; }
        .btn:hover { background: #1e40af; }
        .btn-outline { background: #fff; color: #2563eb; border: 1px solid #2563eb; }
        .btn-outline:hover { background: #eff6ff; }
        canvas { margin-top: 16px; }
        #diagramRangkaian { margin-top: 12px; border: 1px solid #eee; border-radius: 6px; background: #fafafa; }
    </style>
</head>
<body>

<div class="card">
    <h1>Hasil Analisis Rangkaian Listrik ({{ $jumlahLoop }} Loop)</h1>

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

    <!-- Form tersembunyi untuk export PDF, mengirim ulang data yang sama ke route export -->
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
        <button type="submit" class="btn">Download PDF</button>
    </form>
</div>

<script>
    // ===== DIAGRAM RANGKAIAN (SVG dinamis berdasarkan matriks R dan vektor V) =====
    function gambarDiagram(matriksR, vektorV, n) {
        const lebarBox = 120, tinggiBox = 80, jarak = 60;
        const lebarSvg = n * lebarBox + (n - 1) * jarak + 40;
        const tinggiSvg = 180;

        let svg = `<svg width="${lebarSvg}" height="${tinggiSvg}" xmlns="http://www.w3.org/2000/svg" style="font-family:Arial;">`;

        // Gambar garis penghubung antar loop yang berdekatan (kalau resistansi bersama != 0)
        for (let i = 0; i < n - 1; i++) {
            const rBersama = matriksR[i][i + 1];
            if (Math.abs(rBersama) > 0.0001) {
                const x1 = 20 + i * (lebarBox + jarak) + lebarBox;
                const x2 = 20 + (i + 1) * (lebarBox + jarak);
                const y = 40 + tinggiBox / 2;
                svg += `<line x1="${x1}" y1="${y}" x2="${x2}" y2="${y}" stroke="#2563eb" stroke-width="2"/>`;
                svg += `<text x="${(x1 + x2) / 2}" y="${y - 8}" text-anchor="middle" font-size="12" fill="#2563eb">R=${Math.abs(rBersama)}Ω</text>`;
            }
        }

        // Gambar box tiap loop
        for (let i = 0; i < n; i++) {
            const x = 20 + i * (lebarBox + jarak);
            const y = 40;
            svg += `<rect x="${x}" y="${y}" width="${lebarBox}" height="${tinggiBox}" rx="8" fill="#eff6ff" stroke="#2563eb" stroke-width="1.5"/>`;
            svg += `<text x="${x + lebarBox / 2}" y="${y + 22}" text-anchor="middle" font-size="13" font-weight="bold" fill="#1e40af">Loop ${i + 1}</text>`;
            svg += `<text x="${x + lebarBox / 2}" y="${y + 42}" text-anchor="middle" font-size="12" fill="#444">R = ${matriksR[i][i]} Ω</text>`;
            svg += `<text x="${x + lebarBox / 2}" y="${y + 60}" text-anchor="middle" font-size="12" fill="#444">V = ${vektorV[i]} V</text>`;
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

    new Chart(document.getElementById('grafikKonvergensi'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Error per Iterasi',
                data: errorData,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                tension: 0.2,
                fill: true,
            }]
        },
        options: {
            scales: {
                y: {
                    type: 'logarithmic',
                    title: { display: true, text: 'Error (skala logaritmik)' }
                },
                x: {
                    title: { display: true, text: 'Iterasi ke-' }
                }
            }
        }
    });
</script>
@endif

</body>
</html>