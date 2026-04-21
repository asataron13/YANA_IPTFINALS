<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resident\StoreReservationRequest;
use App\Models\Facility;
use App\Models\Reservation;
use App\Support\ReservationNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        return view('resident.reservations.index', [
            'reservations' => auth()->user()->reservations()->with(['facility', 'gatePass'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('resident.reservations.form', [
            'facilities' => Facility::where('availability_status', 'available')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $reservation = Reservation::create([
                'user_id' => $request->user()->id,
                'facility_id' => $request->facility_id,
                'reservation_number' => ReservationNumber::makeReservation(),
                'purpose' => $request->purpose,
                'reservation_date' => $request->reservation_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'status' => 'pending',
            ]);

            foreach ($request->file('attachments', []) as $index => $file) {
                $reservation->attachments()->create([
                    'file_path' => $file->store('attachments', 'public'),
                    'file_type' => $request->input("attachment_labels.$index", 'supporting document'),
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        });

        return redirect()->route('resident.reservations.index')->with('success', 'Reservation request submitted successfully.');
    }

    public function show(Reservation $reservation): View
    {
        abort_unless(auth()->user()->can('view-reservation', $reservation), 403);

        return view('resident.reservations.show', [
            'reservation' => $reservation->load(['facility', 'attachments', 'gatePass', 'activityLogs.creator']),
        ]);
    }
}
