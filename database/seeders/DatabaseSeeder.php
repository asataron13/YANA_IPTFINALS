<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\GatePass;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@facility.test',
            'role' => 'admin',
        ]);

        $staff = User::factory()->create([
            'name' => 'Reservation Staff',
            'email' => 'staff@facility.test',
            'role' => 'staff',
        ]);

        $residents = User::factory(3)->create();

        $facilities = collect([
            [
                'name' => 'Covered Court',
                'category' => 'Venue',
                'description' => 'Open-air court for sports events and assemblies.',
                'capacity' => 200,
                'location' => 'Central Compound',
            ],
            [
                'name' => 'Barangay Hall',
                'category' => 'Venue',
                'description' => 'Meeting space for consultations and seminars.',
                'capacity' => 80,
                'location' => 'Main Office',
            ],
            [
                'name' => 'Multipurpose Hall',
                'category' => 'Venue',
                'description' => 'Indoor hall for celebrations and workshops.',
                'capacity' => 150,
                'location' => 'Community Center',
            ],
            [
                'name' => 'Projector',
                'category' => 'Equipment',
                'description' => 'Portable projector for presentations.',
                'capacity' => 1,
                'location' => 'Equipment Room',
            ],
            [
                'name' => 'Sound System',
                'category' => 'Equipment',
                'description' => 'Speaker and microphone set.',
                'capacity' => 1,
                'location' => 'Equipment Room',
            ],
        ])->map(fn ($facility) => Facility::create($facility + ['availability_status' => 'available']));

        Reservation::create([
            'user_id' => $residents[0]->id,
            'facility_id' => $facilities[0]->id,
            'reservation_number' => \App\Support\ReservationNumber::makeReservation(),
            'purpose' => 'Youth basketball practice',
            'reservation_date' => now()->addDays(3)->toDateString(),
            'start_time' => '14:00',
            'end_time' => '16:00',
            'status' => 'pending',
        ]);

        $approved = Reservation::create([
            'user_id' => $residents[1]->id,
            'facility_id' => $facilities[2]->id,
            'reservation_number' => \App\Support\ReservationNumber::makeReservation(),
            'purpose' => 'Livelihood training seminar',
            'reservation_date' => now()->addDays(5)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '12:00',
            'status' => 'approved',
            'processed_by' => $staff->id,
            'approved_at' => now()->subDay(),
        ]);

        Reservation::create([
            'user_id' => $residents[2]->id,
            'facility_id' => $facilities[1]->id,
            'reservation_number' => \App\Support\ReservationNumber::makeReservation(),
            'purpose' => 'Private event with incomplete requirements',
            'reservation_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'status' => 'rejected',
            'remarks' => 'Please upload a valid request letter and payment proof.',
            'processed_by' => $admin->id,
            'rejected_at' => now()->subHours(12),
        ]);

        GatePass::updateOrCreate(
            ['reservation_id' => $approved->id],
            [
                'pass_number' => \App\Support\ReservationNumber::makeGatePass(),
                'verification_token' => \App\Support\ReservationNumber::makeVerificationToken(),
                'issued_at' => now(),
                'qr_code' => app(\App\Services\QrCodeService::class)->generate(url('/verify/sample')),
            ]
        );
    }
}
