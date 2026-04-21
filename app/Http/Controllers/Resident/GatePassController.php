<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\GatePass;
use App\Services\PdfService;

class GatePassController extends Controller
{
    public function show(GatePass $gatePass, PdfService $pdfService)
    {
        abort_unless(auth()->user()->can('download-gate-pass', $gatePass), 403);

        return $pdfService->stream('pdf.gate-pass', [
            'gatePass' => $gatePass->load('reservation.user', 'reservation.facility'),
        ], $gatePass->pass_number.'.pdf');
    }

    public function download(GatePass $gatePass, PdfService $pdfService)
    {
        abort_unless(auth()->user()->can('download-gate-pass', $gatePass), 403);

        return $pdfService->download('pdf.gate-pass', [
            'gatePass' => $gatePass->load('reservation.user', 'reservation.facility'),
        ], $gatePass->pass_number.'.pdf');
    }
}
