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
        $adminQuery = User::whereHas('role', fn ($q) => $q->where('slug', '!=', 'participant'));
        $participantQuery = User::where(function ($q) {
            $q->whereDoesntHave('role')
                ->orWhereHas('role', fn ($r) => $r->where('slug', 'participant'));
        });

        $stats = [
            'total_participants' => (clone $participantQuery)->count(),
            'verified_participants' => (clone $participantQuery)->whereNotNull('email_verified_at')->count(),
            'total_admins' => (clone $adminQuery)->count(),
            'active_admins' => (clone $adminQuery)->where('is_active', true)->count(),
            'total_abstracts' => AbstractSubmission::count(),
            'pending_abstracts' => AbstractSubmission::where('status', 'pending')->count(),
            'approved_abstracts' => AbstractSubmission::where('status', 'approved')->count(),
            'paid_payments' => Payment::where('status', 'paid')->count(),
            'pending_bank_transfers' => Payment::where('status', 'awaiting_verification')->count(),
            'revenue_ngn' => (float) Payment::where('status', 'paid')->where('currency', 'NGN')->sum('amount'),
            'revenue_usd' => (float) Payment::where('status', 'paid')->where('currency', 'USD')->sum('amount'),
        ];

        $adminUsers = (clone $adminQuery)->with('role')->latest()->take(6)->get();
        $recentParticipants = (clone $participantQuery)->withCount(['abstracts', 'payments'])->latest()->take(6)->get();
        $recentAbstracts = AbstractSubmission::with('user')->latest()->take(6)->get();
        $recentPayments = Payment::with('user')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'stats',
            'adminUsers',
            'recentParticipants',
            'recentAbstracts',
            'recentPayments'
        ));
    }
}
