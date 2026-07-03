<?php

namespace App\Services;

class GaussEliminationService
{
    /**
     * Menyelesaikan SPL Ax = b menggunakan Eliminasi Gauss (forward elimination + back substitution).
     *
     * @param array $A Matriks koefisien (n x n), array 2 dimensi
     * @param array $b Vektor konstanta (n), array 1 dimensi
     * @return array ['solusi' => [...], 'langkah' => [...], 'error' => null|string]
     */
    public function solve(array $A, array $b): array
    {
        $n = count($A);
        $langkah = [];

        // Gabungkan A dan b jadi matriks augmented [A|b]
        $M = [];
        for ($i = 0; $i < $n; $i++) {
            $M[$i] = $A[$i];
            $M[$i][] = $b[$i];
        }

        // FORWARD ELIMINATION
        for ($k = 0; $k < $n - 1; $k++) {
            // Partial pivoting: cari baris dengan nilai absolut terbesar di kolom k
            $maxRow = $k;
            $maxVal = abs($M[$k][$k]);
            for ($i = $k + 1; $i < $n; $i++) {
                if (abs($M[$i][$k]) > $maxVal) {
                    $maxVal = abs($M[$i][$k]);
                    $maxRow = $i;
                }
            }

            if ($maxVal < 1e-12) {
                return [
                    'solusi' => null,
                    'langkah' => $langkah,
                    'error' => 'Matriks singular atau mendekati singular, tidak ada solusi unik.',
                ];
            }

            // Tukar baris jika perlu
            if ($maxRow !== $k) {
                [$M[$k], $M[$maxRow]] = [$M[$maxRow], $M[$k]];
                $langkah[] = "Tukar baris " . ($k + 1) . " dengan baris " . ($maxRow + 1) . " (partial pivoting)";
            }

            for ($i = $k + 1; $i < $n; $i++) {
                $faktor = $M[$i][$k] / $M[$k][$k];
                for ($j = $k; $j <= $n; $j++) {
                    $M[$i][$j] -= $faktor * $M[$k][$j];
                }
                $langkah[] = "Baris " . ($i + 1) . " = Baris " . ($i + 1) . " - (" . round($faktor, 4) . ") x Baris " . ($k + 1);
            }
        }

        // BACK SUBSTITUTION
        $x = array_fill(0, $n, 0);
        for ($i = $n - 1; $i >= 0; $i--) {
            $sum = $M[$i][$n];
            for ($j = $i + 1; $j < $n; $j++) {
                $sum -= $M[$i][$j] * $x[$j];
            }
            if (abs($M[$i][$i]) < 1e-12) {
                return [
                    'solusi' => null,
                    'langkah' => $langkah,
                    'error' => 'Pembagian dengan nilai mendekati nol saat back substitution.',
                ];
            }
            $x[$i] = $sum / $M[$i][$i];
        }

        return [
            'solusi' => $x,
            'langkah' => $langkah,
            'matriks_akhir' => $M,
            'error' => null,
        ];
    }
}