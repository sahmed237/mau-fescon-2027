<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParticipantProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('participant.profile', [
            'user' => $request->user(),
            'categories' => User::CATEGORIES,
            'hasPaid' => $request->user()->hasPaidRegistration(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:200'],
        ];

        if (! $user->hasPaidRegistration()) {
            $rules['participant_category'] = ['required', Rule::in(array_keys(User::CATEGORIES))];
        }

        $validated = $request->validate($rules);
        $user->update($validated);

        return back()->with('success', 'Your participant profile has been updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}
