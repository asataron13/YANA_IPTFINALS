<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\GatePass;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function form(): View
    {
        return view('staff.verification.form');
    }

    public function show(string $token): View
    {
        $gatePass = GatePass::where('verification_token', $token)
            ->with('reservation.user', 'reservation.facility')
            ->firstOrFail();

        return view('staff.verification.show', compact('gatePass'));
    }
}
