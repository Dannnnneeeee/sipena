<?php

namespace App\Support;

/**
 * NilaiHelper — implementasi PEMROGRAMAN TERSTRUKTUR.
 * Berisi fungsi/prosedur murni (stateless): input -> output, tanpa menyimpan state.
 * Empat fungsi sesuai soal: validasi, perhitungan, kelulusan, laporan.
 */
final class NilaiHelper
{
    /** Batas KKM kelulusan sesuai dokumen. */
    public const KKM = 70;

    /**
     * Fungsi 1 — Validasi nilai: pastikan berada di rentang 0..100.
     */
    public static function validasiNilai(int|float $nilai): bool
    {
        return $nilai >= 0 && $nilai <= 100;
    }

    /**
     * Fungsi 2 — Perhitungan nilai akhir.
     * Rumus: (30% x Tugas) + (30% x UTS) + (40% x UAS).
     */
    public static function hitungNilaiAkhir(float $tugas, float $uts, float $uas): float
    {
        return round((0.30 * $tugas) + (0.30 * $uts) + (0.40 * $uas), 2);
    }

    /**
     * Fungsi 3 — Penentuan status kelulusan berdasarkan KKM.
     */
    public static function tentukanKelulusan(float $nilaiAkhir, int $kkm = self::KKM): string
    {
        return $nilaiAkhir >= $kkm ? 'Lulus' : 'Tidak Lulus';
    }

    /**
     * Fungsi 4 — Pengolahan laporan: ringkasan dari sekumpulan nilai.
     * Mengembalikan jumlah, rata-rata, jumlah lulus, dan jumlah tidak lulus.
     * @param iterable<\App\Models\Nilai> $daftarNilai
     * @return array{total:int, rata_rata:float, lulus:int, tidak_lulus:int}
     */
    public static function olahLaporan(iterable $daftarNilai): array
    {
        $total = 0;
        $jumlahNilai = 0.0;
        $lulus = 0;

        foreach ($daftarNilai as $n) {
            $total++;
            $jumlahNilai += (float) $n->nilai_akhir;
            if ($n->status === 'Lulus') {
                $lulus++;
            }
        }

        return [
            'total'       => $total,
            'rata_rata'   => $total > 0 ? round($jumlahNilai / $total, 2) : 0.0,
            'lulus'       => $lulus,
            'tidak_lulus' => $total - $lulus,
        ];
    }
}