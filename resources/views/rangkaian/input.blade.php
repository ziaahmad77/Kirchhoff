<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Analisis Rangkaian Listrik - SPL</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { font-size: 22px; }
        h2 { font-size: 16px; color: #444; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="number"] { padding: 6px; border: 1px solid #ccc; border-radius: 4px; width: 80px; }
        input[type="text"] { padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
        table { border-collapse: collapse; margin-top: 12px; }
        table td { padding: 4px; text-align: center; }
        .btn { background: #2563eb; color: #fff; border: none; padding: 10px 18px; border-radius: 5px; cursor: pointer; font-size: 14px; margin-top: 16px; }
        .btn:hover { background: #1e40af; }
        .keterangan { font-size: 13px; color: #666; margin-top: 6px; }
        .error-list { color: #c0392b; }
    </style>
</head>
<body>

<div class="card">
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

<script>
    function buatMatriks() {
        const n = parseInt(document.getElementById('jumlah_loop').value);
        const areaR = document.getElementById('areaMatriksR');
        const areaV = document.getElementById('areaVektorV');

        // Bangun tabel matriks R (n x n)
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

        // Bangun input vektor V (n baris)
        let tabelV = '<table>';
        for (let i = 0; i < n; i++) {
            tabelV += `<tr><td>V${i + 1} =</td><td><input type="text" name="vektor_v[${i}]" value="0" required></td></tr>`;
        }
        tabelV += '</table>';
        areaV.innerHTML = tabelV;
    }

    // Panggil sekali saat halaman dimuat supaya form awal langsung terisi
    window.onload = buatMatriks;
</script>

</body>
</html>