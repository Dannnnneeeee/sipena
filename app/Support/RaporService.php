<?php

namespace App\Support;

use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RaporService
{
    public static function unduh(Siswa $siswa): StreamedResponse
    {
        $daftarNilai = $siswa->nilai()->with('guru')->get();
        $ringkasan = NilaiHelper::olahLaporan($daftarNilai);

        $statusAkhir = ($ringkasan['total'] > 0 && $ringkasan['tidak_lulus'] === 0)
            ? 'LULUS' : 'TIDAK LULUS';

        $pdf = Pdf::loadView('rapor', compact('siswa', 'daftarNilai', 'ringkasan', 'statusAkhir'));

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "rapor-{$siswa->nis}.pdf"
        );
    }
}