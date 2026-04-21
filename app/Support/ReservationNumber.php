<?php

namespace App\Support;

use App\Models\GatePass;
use App\Models\Reservation;
use Illuminate\Support\Str;

class ReservationNumber
{
    public static function makeReservation(): string
    {
        do {
            $value = 'RES-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (Reservation::where('reservation_number', $value)->exists());

        return $value;
    }

    public static function makeGatePass(): string
    {
        do {
            $value = 'GP-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (GatePass::where('pass_number', $value)->exists());

        return $value;
    }

    public static function makeVerificationToken(): string
    {
        do {
            $value = Str::uuid()->toString();
        } while (GatePass::where('verification_token', $value)->exists());

        return $value;
    }
}
