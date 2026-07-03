<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPerhitungan;
use App\Services\GaussEliminationService;
use App\Services\GaussSeidelService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RangkaianController extends Controller
{
    protected GaussEliminationService $gaussService;
    protected GaussSeidelService $seidelService;

    public function __construct(GaussEliminationService $gaussService, GaussSeidelService $seidelService)
    {
        $this->gaussService = $gaussService;
        $this->seidelService = $seidelService;
    }

    public function index()
    {
        return view('rangkaian.input');
    }

    /**
     * Susun ulang input form (matriks_r[i][j], vektor_v[i]) jadi array A dan b siap pakai.
     */
    private function susunMatriks(array $validated): array
    {
        $n = (int) $validated['jumlah_loop'];

        $A = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $A[$i][$j] = (float) $validated['matriks_r'][$i][$j];
            }
        }

        $b = array_map('floatval', $validated['vektor_v']);

        return [$n, $A, $b];
    }

    public function hitung(Request $request)
    {
        $validated = $request->validate([
            'jumlah_loop' => 'required|integer|min:2|max:10',
            'matriks_r' => 'required|array',
            'vektor_v' => 'required|array',
            'toleransi' => 'nullable|numeric|min:0.0000001',
            'max_iterasi' => 'nullable|integer|min:1|max:1000',
        ]);

        [$n, $A, $b] = $this->susunMatriks($validated);

        $toleransi = $validated['toleransi'] ?? 0.0001;
        $maxIterasi = $validated['max_iterasi'] ?? 100;

        $hasilGauss = $this->gaussService->solve($A, $b);
        $hasilSeidel = $this->seidelService->solve($A, $b, (float) $toleransi, (int) $maxIterasi);

        // Simpan ke riwayat hanya kalau perhitungan berhasil (tidak error)
        if (!$hasilGauss['error']) {
            RiwayatPerhitungan::create([
                'jumlah_loop' => $n,
                'matriks_r' => $A,
                'vektor_v' => $b,
                'hasil_gauss' => $hasilGauss,
                'hasil_seidel' => $hasilSeidel,
            ]);
        }

        return view('rangkaian.hasil', [
            'jumlahLoop' => $n,
            'matriksR' => $A,
            'vektorV' => $b,
            'hasilGauss' => $hasilGauss,
            'hasilSeidel' => $hasilSeidel,
        ]);
    }

    public function riwayat()
    {
        $data = RiwayatPerhitungan::latest()->paginate(10);

        return view('rangkaian.riwayat', ['data' => $data]);
    }

    public function lihatRiwayat(int $id)
    {
        $riwayat = RiwayatPerhitungan::findOrFail($id);

        return view('rangkaian.hasil', [
            'jumlahLoop' => $riwayat->jumlah_loop,
            'matriksR' => $riwayat->matriks_r,
            'vektorV' => $riwayat->vektor_v,
            'hasilGauss' => $riwayat->hasil_gauss,
            'hasilSeidel' => $riwayat->hasil_seidel,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $validated = $request->validate([
            'jumlah_loop' => 'required|integer|min:2|max:10',
            'matriks_r' => 'required|array',
            'vektor_v' => 'required|array',
            'toleransi' => 'nullable|numeric|min:0.0000001',
            'max_iterasi' => 'nullable|integer|min:1|max:1000',
        ]);

        [$n, $A, $b] = $this->susunMatriks($validated);

        $toleransi = $validated['toleransi'] ?? 0.0001;
        $maxIterasi = $validated['max_iterasi'] ?? 100;

        $hasilGauss = $this->gaussService->solve($A, $b);
        $hasilSeidel = $this->seidelService->solve($A, $b, (float) $toleransi, (int) $maxIterasi);

        $pdf = Pdf::loadView('rangkaian.pdf', [
            'jumlahLoop' => $n,
            'matriksR' => $A,
            'vektorV' => $b,
            'hasilGauss' => $hasilGauss,
            'hasilSeidel' => $hasilSeidel,
        ]);

        return $pdf->download('hasil-analisis-rangkaian.pdf');
    }
}