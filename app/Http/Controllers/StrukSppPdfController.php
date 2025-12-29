<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class StrukSppPdfController
{
    public function download(\App\Models\PembayaranSpp $pembayaran)
    {
        // pastikan pembayaran ini milik anak dari ortu login
        $ortuId = Auth::guard('orang_tua')->id(); // from auth
        $allowed = $pembayaran->siswa()->where('wali_id', $ortuId)->exists();
        abort_unless($allowed, 403);

        $pembayaran->load(['siswa.kelas', 'details']); // details: bulan yang dibayar, dll

        $pdf = Pdf::loadView('pdf.struk_spp', [
            'p' => $pembayaran,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("struk-spp-{$pembayaran->id}.pdf");
    }
}
