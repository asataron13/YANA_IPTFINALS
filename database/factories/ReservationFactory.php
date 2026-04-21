<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use App\Support\ReservationNumber;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'facility_id' => Facility::factory(),
            'reservation_number' => ReservationNumber::makeReservation(),
            'purpose' => fake()->sentence(),
            'reservation_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'status' => fake()->randomElement(['pending', 'approved', 'rejected']),
            'remarks' => fake()->boolean(40) ? fake()->sentence() : null,
            'approved_at' => null,
            'rejected_at' => null,
        ];
    }
}
