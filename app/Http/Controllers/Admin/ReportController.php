<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $year = $request->integer('year', now()->year);
        $month = $request->integer('month', now()->month);

        $dailyReservations = Reservation::query()
            ->selectRaw('reservation_date, COUNT(*) as total')
            ->whereYear('reservation_date', $year)
            ->whereMonth('reservation_date', $month)
            ->groupBy('reservation_date')
            ->orderBy('reservation_date')
            ->get();

        $monthlyReservations = Reservation::query()
            ->selectRaw("DATE_FORMAT(reservation_date, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $statusTotals = Reservation::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $mostReservedFacility = Facility::query()
            ->select('facilities.name', DB::raw('COUNT(reservations.id) as total'))
            ->leftJoin('reservations', 'reservations.facility_id', '=', 'facilities.id')
            ->groupBy('facilities.id', 'facilities.name')
            ->orderByDesc('total')
            ->first();

        $peakDates = Reservation::query()
            ->select('reservation_date', DB::raw('COUNT(*) as total'))
            ->groupBy('reservation_date')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $perFacility = Facility::query()
            ->select('facilities.name', 'facilities.category', DB::raw('COUNT(reservations.id) as total'))
            ->leftJoin('reservations', 'reservations.facility_id', '=', 'facilities.id')
            ->groupBy('facilities.id', 'facilities.name', 'facilities.category')
            ->orderByDesc('total')
            ->get();

        $topUsers = User::query()
            ->select('users.name', DB::raw('COUNT(reservations.id) as total'))
            ->join('reservations', 'reservations.user_id', '=', 'users.id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $averageApprovalTime = Reservation::query()
            ->whereNotNull('approved_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as avg_hours')
            ->value('avg_hours');

        $facilityUsageByMonth = Reservation::query()
            ->selectRaw("facilities.name as facility, DATE_FORMAT(reservation_date, '%Y-%m') as month, COUNT(*) as total")
            ->join('facilities', 'facilities.id', '=', 'reservations.facility_id')
            ->groupBy('facility', 'month')
            ->orderBy('month')
            ->get();

        $facilityTypeTotals = Facility::query()
            ->select('category', DB::raw('COUNT(reservations.id) as total'))
            ->leftJoin('reservations', 'reservations.facility_id', '=', 'facilities.id')
            ->groupBy('category')
            ->get();

        $usersWithPending = User::query()
            ->select('users.name', DB::raw('COUNT(reservations.id) as total'))
            ->join('reservations', 'reservations.user_id', '=', 'users.id')
            ->where('reservations.status', 'pending')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->get();

        $userHistory = Reservation::query()->with(['user', 'facility'])->latest()->limit(15)->get();

        return view('admin.reports.index', compact(
            'year',
            'month',
            'dailyReservations',
            'monthlyReservations',
            'statusTotals',
            'mostReservedFacility',
            'peakDates',
            'perFacility',
            'topUsers',
            'averageApprovalTime',
            'facilityUsageByMonth',
            'facilityTypeTotals',
            'usersWithPending',
            'userHistory'
        ));
    }

    public function pdf(PdfService $pdfService)
    {
        return $pdfService->stream('pdf.reports', [
            'generatedAt' => now(),
            'reservations' => Reservation::with(['user', 'facility'])->latest()->get(),
            'summary' => [
                'total' => Reservation::count(),
                'approved' => Reservation::where('status', 'approved')->count(),
                'rejected' => Reservation::where('status', 'rejected')->count(),
                'pending' => Reservation::where('status', 'pending')->count(),
            ],
        ], 'reservation-report.pdf');
    }
}
