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

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('role')->withCount(['abstracts', 'payments'])->latest();

        if ($request->filled('search')) {
            $term = '%' . $request->string('search') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('affiliation', 'like', $term);
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->integer('role_id'));
        }

        return view('admin.users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'roles' => Role::orderBy('name')->get(),
            'categories' => User::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'affiliation' => ['nullable', 'string', 'max:200'],
            'participant_category' => ['required', Rule::in(array_keys(User::CATEGORIES))],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'affiliation' => $validated['affiliation'] ?? null,
            'participant_category' => $validated['participant_category'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => $request->boolean('mark_verified') ? now() : null,
            'is_active' => true,
        ]);

        return back()->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role_id' => ['required', 'exists:roles,id'],
            'participant_category' => ['required', Rule::in(array_keys(User::CATEGORIES))],
            'is_active' => ['required', 'boolean'],
            'verify_email' => ['nullable', 'boolean'],
        ]);

        $data = [
            'name' => $validated['name'],
            'role_id' => $validated['role_id'],
            'participant_category' => $validated['participant_category'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if ($request->boolean('verify_email') && ! $user->email_verified_at) {
            $data['email_verified_at'] = now();
        }

        $user->update($data);

        return back()->with('success', "Updated user {$user->name}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted.');
    }
}
