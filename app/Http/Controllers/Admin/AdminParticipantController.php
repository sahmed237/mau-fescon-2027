<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminParticipantController extends Controller
{
    public function index(Request $request): View
    {
        $baseQuery = User::where(function ($q) {
            $q->whereDoesntHave('role')
                ->orWhereHas('role', fn ($r) => $r->where('slug', 'participant'));
        });

        $query = (clone $baseQuery)
            ->withCount(['abstracts', 'payments'])
            ->with(['payments' => fn ($p) => $p->where('status', 'paid')])
            ->latest();

        if ($request->filled('search')) {
            $term = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('affiliation', 'like', $term);
            });
        }

        if ($request->filled('category')) {
            $query->where('participant_category', $request->string('category'));
        }

        if ($request->filled('verified')) {
            if ($request->string('verified')->toString() === 'yes') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->string('verified')->toString() === 'no') {
                $query->whereNull('email_verified_at');
            }
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'verified' => (clone $baseQuery)->whereNotNull('email_verified_at')->count(),
            'with_abstracts' => (clone $baseQuery)->whereHas('abstracts')->count(),
            'paid' => (clone $baseQuery)->whereHas('payments', fn ($p) => $p->where('status', 'paid'))->count(),
        ];

        return view('admin.participants.index', [
            'participants' => $query->paginate(15)->withQueryString(),
            'categories' => User::categoryMap(false),
            'stats' => $stats,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'affiliation' => ['nullable', 'string', 'max:200'],
            'participant_category' => ['required', Rule::in(array_keys(User::categoryMap(false)))],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $participantRole = Role::where('slug', 'participant')->first();

        User::create([
            'role_id' => $participantRole?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'affiliation' => $validated['affiliation'] ?? null,
            'participant_category' => $validated['participant_category'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => $request->boolean('mark_verified') ? now() : null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Participant added successfully.');
    }

    public function update(Request $request, User $participant): RedirectResponse
    {
        $validated = $request->validate([
            'participant_category' => ['required', Rule::in(array_keys(User::categoryMap(false)))],
            'is_active' => ['required', 'boolean'],
            'verify_email' => ['nullable', 'boolean'],
        ]);

        $data = [
            'participant_category' => $validated['participant_category'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if ($request->boolean('verify_email') && ! $participant->email_verified_at) {
            $data['email_verified_at'] = now();
        }

        $participant->update($data);

        return back()->with('success', "Updated participant {$participant->name}.");
    }

    public function destroy(User $participant): RedirectResponse
    {
        if ($participant->canAccessAdmin()) {
            return back()->with('error', 'Admin accounts must be managed from the Admin Users page.');
        }

        $participant->delete();

        return back()->with('success', 'Participant removed.');
    }
}
