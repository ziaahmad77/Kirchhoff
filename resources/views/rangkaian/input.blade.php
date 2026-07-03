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
        <span class="eyebrow">Langkah 1 · Susun Persamaan</span>
        <h1>Kalkulator Analisis Rangkaian Listrik (Hukum Kirchhoff)</h1>
        <p>Aplikasi ini menyelesaikan Sistem Persamaan Linier (SPL) hasil analisis mesh/loop pada rangkaian listrik, menggunakan metode <b>Eliminasi Gauss</b> dan <b>Gauss-Seidel</b>.</p>

        @if ($errors->any())
            <div class="error-list">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rangkaian.hitung') }}" method="POST" id="formRangkaian">
            @csrf

            <label for="jumlah_loop">Jumlah Loop (n)</label>
            <input type="number" name="jumlah_loop" id="jumlah_loop" min="2" max="10" value="2" onchange="buatMatriks()">
            <div class="keterangan">Masukkan jumlah loop pada rangkaian (2 - 10), lalu tabel matriks di bawah akan menyesuaikan otomatis.</div>

            <h2>Matriks Resistansi (R)</h2>
            <div class="keterangan">Diagonal = total resistansi loop tersebut. Luar diagonal = resistansi bersama antar loop (biasanya bertanda negatif).</div>
            <div id="areaMatriksR"></div>

            <h2>Vektor Sumber Tegangan (V)</h2>
            <div id="areaVektorV"></div>

            <h2>Parameter Gauss-Seidel</h2>
            <label for="toleransi">Toleransi Error</label>
            <input type="text" name="toleransi" id="toleransi" value="0.0001">

            <label for="max_iterasi">Maksimal Iterasi</label>
            <input type="number" name="max_iterasi" id="max_iterasi" value="100" min="1" max="1000">

            <br>
            <button type="submit" class="btn">Hitung Sistem Persamaan</button>
        </form>
    </div>
</div>

<script>
    function buatMatriks() {
        const n = parseInt(document.getElementById('jumlah_loop').value);
        const areaR = document.getElementById('areaMatriksR');
        const areaV = document.getElementById('areaVektorV');

        let tabelR = '<table>';
        for (let i = 0; i < n; i++) {
            tabelR += '<tr>';
            for (let j = 0; j < n; j++) {
                tabelR += `<td><input type="text" name="matriks_r[${i}][${j}]" value="0" required></td>`;
            }
            tabelR += '</tr>';
        }
        tabelR += '</table>';
        areaR.innerHTML = tabelR;

        let tabelV = '<table>';
        for (let i = 0; i < n; i++) {
            tabelV += `<tr><td>V${i + 1} =</td><td><input type="text" name="vektor_v[${i}]" value="0" required></td></tr>`;
        }
        tabelV += '</table>';
        areaV.innerHTML = tabelV;
    }

    window.onload = buatMatriks;
</script>
</body>
</html>
