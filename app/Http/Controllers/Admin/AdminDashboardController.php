<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AbstractSubmission;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'verified_users' => User::whereNotNull('email_verified_at')->count(),
            'total_abstracts' => AbstractSubmission::count(),
            'pending_abstracts' => AbstractSubmission::where('status', 'pending')->count(),
            'approved_abstracts' => AbstractSubmission::where('status', 'approved')->count(),
            'paid_payments' => Payment::where('status', 'paid')->count(),
            'pending_bank_transfers' => Payment::where('status', 'awaiting_verification')->count(),
            'revenue_ngn' => (float) Payment::where('status', 'paid')->where('currency', 'NGN')->sum('amount'),
            'revenue_usd' => (float) Payment::where('status', 'paid')->where('currency', 'USD')->sum('amount'),
        ];

        $recentAbstracts = AbstractSubmission::with('user')->latest()->take(6)->get();
        $recentPayments = Payment::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentAbstracts', 'recentPayments'));
    }
}
