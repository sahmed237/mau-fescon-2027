<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipantDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $abstracts = $user->abstracts()->latest()->get();
        $payments = $user->payments()->latest()->get();
        $requireApproval = Setting::getValue('require_approval_for_payment', '0') === '1';
        $canPay = ! $requireApproval || $user->hasApprovedAbstract();

        return view('participant.dashboard', [
            'user' => $user,
            'abstracts' => $abstracts,
            'payments' => $payments,
            'categoryInfo' => $user->categoryInfo(),
            'canPay' => $canPay,
            'requireApproval' => $requireApproval,
        ]);
    }
}
