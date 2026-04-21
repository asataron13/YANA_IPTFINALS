<?php

namespace App\Observers;

use App\Mail\GatePassReadyMail;
use App\Mail\ReservationApprovedMail;
use App\Mail\ReservationRejectedMail;
use App\Models\ActivityLog;
use App\Models\GatePass;
use App\Models\Reservation;
use App\Services\QrCodeService;
use App\Support\ReservationNumber;
use Illuminate\Support\Facades\Mail;

class ReservationObserver
{
    public function created(Reservation $reservation): void
    {
        ActivityLog::create([
            'reservation_id' => $reservation->id,
            'action' => 'created',
            'description' => 'Reservation request submitted.',
            'created_by' => $reservation->user_id,
        ]);
    }

    public function updated(Reservation $reservation): void
    {
        if ($reservation->wasChanged('status')) {
            ActivityLog::create([
                'reservation_id' => $reservation->id,
                'action' => $reservation->status,
                'description' => 'Reservation status changed to '.strtoupper($reservation->status).'.',
                'created_by' => $reservation->processed_by ?? $reservation->user_id,
            ]);
        }

        if ($reservation->wasChanged('status') && $reservation->status === 'approved') {
            $gatePass = GatePass::firstOrCreate(
                ['reservation_id' => $reservation->id],
                [
                    'pass_number' => ReservationNumber::makeGatePass(),
                    'verification_token' => ReservationNumber::makeVerificationToken(),
                    'issued_at' => now(),
                ],
            );

            if (! $gatePass->qr_code) {
                $gatePass->update([
                    'qr_code' => app(QrCodeService::class)->generate(route('verification.show', $gatePass->verification_token)),
                    'issued_at' => $gatePass->issued_at ?? now(),
                ]);
            }

            Mail::to($reservation->user->email)->send(new ReservationApprovedMail($reservation));
            Mail::to($reservation->user->email)->send(new GatePassReadyMail($reservation));
        }

        if ($reservation->wasChanged('status') && $reservation->status === 'rejected') {
            Mail::to($reservation->user->email)->send(new ReservationRejectedMail($reservation));
        }
    }
}
