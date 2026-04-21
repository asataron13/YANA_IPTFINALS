<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\UpdateReservationStatusRequest;
use App\Models\Reservation;
use App\Services\PdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationReviewController extends Controller
{
    public function index(): View
    {
        return view('staff.reservations.index', [
            'reservations' => Reservation::forDashboard()->latest()->paginate(10),
        ]);
    }

    public function show(Reservation $reservation): View
    {
        return view('staff.reservations.show', [
            'reservation' => $reservation->load(['user', 'facility', 'attachments', 'gatePass', 'activityLogs.creator']),
        ]);
    }

    public function update(UpdateReservationStatusRequest $request, Reservation $reservation): RedirectResponse
    {
        $reservation->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
            'processed_by' => $request->user()->id,
            'approved_at' => $request->status === 'approved' ? now() : null,
            'rejected_at' => $request->status === 'rejected' ? now() : null,
        ]);

        return redirect()->route('staff.reservations.show', $reservation)->with('success', 'Reservation updated successfully.');
    }

    public function gatePass(Reservation $reservation, PdfService $pdfService)
    {
        abort_unless($reservation->status === 'approved' && $reservation->gatePass, 404);

        return $pdfService->stream('pdf.gate-pass', [
            'gatePass' => $reservation->gatePass->load('reservation.user', 'reservation.facility'),
        ], $reservation->gatePass->pass_number.'.pdf');
    }

    public function reservationSlip(Reservation $reservation, PdfService $pdfService)
    {
        return $pdfService->stream('pdf.reservation-slip', [
            'reservation' => $reservation->load(['user', 'facility', 'attachments']),
        ], $reservation->reservation_number.'.pdf');
    }
}
