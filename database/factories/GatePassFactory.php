<?php

namespace Database\Factories;

use App\Models\GatePass;
use App\Models\Reservation;
use App\Support\ReservationNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

class GatePassFactory extends Factory
{
    protected $model = GatePass::class;

    public function definition(): array
    {
        return [
            'reservation_id' => Reservation::factory(),
            'pass_number' => ReservationNumber::makeGatePass(),
            'verification_token' => ReservationNumber::makeVerificationToken(),
            'issued_at' => now(),
        ];
    }
}
