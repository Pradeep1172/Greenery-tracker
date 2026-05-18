<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectAfterLogin();
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register', [
            'roles' => User::rolesForRegistration(),
            'organizationTypes' => User::organizationTypes(),
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in([User::ROLE_PROPOSER, User::ROLE_CITIZEN])],
            'organization_type' => [
                Rule::requiredIf(fn () => $request->role === User::ROLE_PROPOSER),
                'nullable',
                Rule::in([\App\Models\Organization::TYPE_COMMUNITY_LEADER, \App\Models\Organization::TYPE_ENVIRONMENTAL]),
            ],
            'organization_name' => [
                Rule::requiredIf(fn () => $request->role === User::ROLE_PROPOSER),
                'nullable',
                'string',
                'max:255',
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
        ]);

        $userData = $validated;
        unset($userData['organization_type'], $userData['organization_name']);

        $organization_id = null;
        if ($request->role === User::ROLE_PROPOSER) {
            $org = \App\Models\Organization::create([
                'name' => $request->organization_name,
                'type' => $request->organization_type,
            ]);
            $organization_id = $org->id;
        }

        $user = User::create([
            ...$userData,
            'organization_id' => $organization_id,
            'status' => User::STATUS_PENDING,
        ]);

        $this->sendOtp($user);
        
        $user->notify(new \App\Notifications\UserRegisteredNotification());

        Auth::login($user);

        return redirect()->route('otp.notice');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function pendingApproval()
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isApproved() || $user->isAdmin()) {
            return redirect()->route('dashboard');
        }

        if ($user->status === User::STATUS_REJECTED) {
            return redirect()->route('rejected');
        }

        return view('auth.pending');
    }

    public function rejected()
    {
        $user = auth()->user();

        if (! $user || $user->status !== User::STATUS_REJECTED) {
            return redirect()->route('home');
        }

        return view('auth.rejected', compact('user'));
    }

    protected function redirectAfterLogin()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isPending()) {
            return redirect()->route('pending-approval');
        }

        if ($user->status === User::STATUS_REJECTED) {
            return redirect()->route('rejected');
        }

        return redirect()->route('dashboard');
    }

    public function showOtpVerification()
    {
        $user = auth()->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('pending-approval');
        }
        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $user = auth()->user();

        $otpRecord = \App\Models\Otp::where('email', $user->email)
            ->where('otp', $request->otp)
            ->latest()
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Invalid OTP code. Please try again.']);
        }

        if (now()->isAfter($otpRecord->expires_at)) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        $user->email_verified_at = now();
        $user->save();

        \App\Models\Otp::where('email', $user->email)->delete();

        return redirect()->route('pending-approval')->with('success', 'Email verified successfully! Your account is now under review.');
    }

    public function resendOtp(Request $request)
    {
        $user = auth()->user();
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('pending-approval');
        }

        // Prevent spamming
        $recentOtp = \App\Models\Otp::where('email', $user->email)->latest()->first();
        if ($recentOtp && now()->diffInSeconds($recentOtp->created_at) < 60) {
            return back()->withErrors(['otp' => 'Please wait 60 seconds before requesting another OTP.']);
        }

        $this->sendOtp($user);

        return back()->with('message', 'A new OTP has been sent to your email.');
    }

    protected function sendOtp($user)
    {
        $otp = sprintf("%06d", mt_rand(100000, 999999));
        
        \App\Models\Otp::create([
            'email' => $user->email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(2),
        ]);

        \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OtpMail($otp));
    }
}
