<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::count(),
            'facilities' => Facility::count(),
            'pending' => Reservation::where('status', 'pending')->count(),
            'approved' => Reservation::where('status', 'approved')->count(),
        ];

        $mostReservedFacility = Facility::query()
            ->select('facilities.name', DB::raw('COUNT(reservations.id) as total'))
            ->leftJoin('reservations', 'reservations.facility_id', '=', 'facilities.id')
            ->groupBy('facilities.id', 'facilities.name')
            ->orderByDesc('total')
            ->first();

        $topUsers = User::query()
            ->select('users.name', DB::raw('COUNT(reservations.id) as total'))
            ->join('reservations', 'reservations.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $usageByMonth = Reservation::query()
            ->selectRaw("DATE_FORMAT(reservation_date, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard.index', compact('stats', 'mostReservedFacility', 'topUsers', 'usageByMonth'));
    }
}
