<?php

namespace App\Services;

class GaussSeidelService
{
    /**
     * Menyelesaikan SPL Ax = b menggunakan metode iteratif Gauss-Seidel.
     *
     * @param array $A Matriks koefisien (n x n)
     * @param array $b Vektor konstanta (n)
     * @param float $toleransi Batas error yang diterima (default 0.0001)
     * @param int $maxIterasi Jumlah iterasi maksimal (default 100)
     * @return array ['solusi' => [...], 'iterasi' => [...], 'konvergen' => bool, 'error' => null|string]
     */
    public function solve(array $A, array $b, float $toleransi = 0.0001, int $maxIterasi = 100): array
    {
        $n = count($A);
        $x = array_fill(0, $n, 0.0); // Tebakan awal: semua nol
        $riwayatIterasi = [];

        // Cek dominasi diagonal (syarat konvergensi Gauss-Seidel), beri peringatan jika tidak terpenuhi
        $dominanDiagonal = true;
        for ($i = 0; $i < $n; $i++) {
            $jumlahLuarDiagonal = 0;
            for ($j = 0; $j < $n; $j++) {
                if ($j !== $i) {
                    $jumlahLuarDiagonal += abs($A[$i][$j]);
                }
            }
            if (abs($A[$i][$i]) < $jumlahLuarDiagonal) {
                $dominanDiagonal = false;
                break;
            }
        }

        $konvergen = false;

        for ($iter = 1; $iter <= $maxIterasi; $iter++) {
            $xLama = $x;
            $errorMaks = 0;

            for ($i = 0; $i < $n; $i++) {
                if (abs($A[$i][$i]) < 1e-12) {
                    return [
                        'solusi' => null,
                        'iterasi' => $riwayatIterasi,
                        'konvergen' => false,
                        'dominan_diagonal' => $dominanDiagonal,
                        'error' => 'Elemen diagonal bernilai nol, Gauss-Seidel tidak bisa dilanjutkan.',
                    ];
                }

                $sum = $b[$i];
                for ($j = 0; $j < $n; $j++) {
                    if ($j !== $i) {
                        $sum -= $A[$i][$j] * $x[$j];
                    }
                }
                $x[$i] = $sum / $A[$i][$i];

                $errorNilai = abs($x[$i] - $xLama[$i]);
                if ($errorNilai > $errorMaks) {
                    $errorMaks = $errorNilai;
                }
            }

            $riwayatIterasi[] = [
                'iterasi' => $iter,
                'nilai_x' => $x,
                'error' => $errorMaks,
            ];

            if ($errorMaks < $toleransi) {
                $konvergen = true;
                break;
            }
        }

        return [
            'solusi' => $x,
            'iterasi' => $riwayatIterasi,
            'konvergen' => $konvergen,
            'dominan_diagonal' => $dominanDiagonal,
            'error' => $konvergen ? null : 'Tidak konvergen dalam ' . $maxIterasi . ' iterasi. Coba tambah iterasi maksimal atau periksa matriks.',
        ];
    }
}