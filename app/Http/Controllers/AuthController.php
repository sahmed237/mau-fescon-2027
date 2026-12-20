<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\ConferenceMailer;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email address or password.']);
        }

        $request->session()->regenerate();

        $user = $request->user();
        if (! $user->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => 'Your account has been deactivated. Please contact the conference desk.']);
        }

        if ($user->canAccessAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Administrator accounts must sign in through the Admin Login page.']);
        }

        return redirect()->intended(route('participant.dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register', [
            'categories' => User::categoryMap(true),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $allowedCategories = array_keys(User::categoryMap(true));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:40'],
            'affiliation' => ['required', 'string', 'max:200'],
            'participant_category' => ['required', Rule::in($allowedCategories)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $participantRole = Role::where('slug', 'participant')->first();

        $user = User::create([
            'role_id' => $participantRole?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'affiliation' => $validated['affiliation'],
            'participant_category' => $validated['participant_category'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        Auth::login($user);

        try {
            $user->sendEmailVerificationNotification();

            return redirect()->route('verification.notice')
                ->with('status', 'Account created! We have sent a verification link to your email address.');
        } catch (\Throwable $e) {
            Log::error('Registration verification email failed for ' . $user->email . ': ' . $e->getMessage());

            return redirect()->route('verification.notice')
                ->with('warning', 'Your account was created, but we could not send the verification email right now. Please try clicking "Resend Verification Email" shortly or contact the conference desk.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'You have been signed out.');
    }

    public function verificationNotice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route($request->user()->canAccessAdmin() ? 'admin.dashboard' : 'participant.dashboard');
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->fulfill();

            $user = $request->user();
            ConferenceMailer::sendTemplate('registration_confirmation', $user, [
                'name' => $user->name,
                'email' => $user->email,
                'category' => $user->categoryInfo()['label'],
            ]);
        }

        return redirect()->route('participant.dashboard')
            ->with('success', 'Your email has been verified and your registration is confirmed!');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route($request->user()->canAccessAdmin() ? 'admin.dashboard' : 'participant.dashboard');
        }

        try {
            $request->user()->sendEmailVerificationNotification();

            return back()->with('status', 'A fresh verification link has been sent to your email address.');
        } catch (\Throwable $e) {
            Log::error('Resend verification email failed for ' . $request->user()->email . ': ' . $e->getMessage());

            return back()->with('warning', 'We could not deliver the verification email at the moment. Please try again shortly or contact the conference desk for assistance.');
        }
    }
}
