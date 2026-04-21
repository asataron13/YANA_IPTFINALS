<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $reservations = $request->user()->reservations()->with(['facility', 'gatePass'])->latest()->take(5)->get();

        return view('resident.dashboard.index', [
            'stats' => [
                'total' => $request->user()->reservations()->count(),
                'pending' => $request->user()->reservations()->where('status', 'pending')->count(),
                'approved' => $request->user()->reservations()->where('status', 'approved')->count(),
                'rejected' => $request->user()->reservations()->where('status', 'rejected')->count(),
            ],
            'reservations' => $reservations,
            'facilities' => Facility::where('availability_status', 'available')->orderBy('name')->get(),
        ]);
    }
}
