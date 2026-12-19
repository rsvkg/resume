<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\SubscriptionPlan;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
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

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (!Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Your account is currently deactivated.',
            ])->onlyInput('email');
        }

        if (Auth::user()->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $reservedUsernames = ['login', 'register', 'logout', 'dashboard', 'admin', 'up', 'storage', 'assets', 'api', 'forgot-password', 'reset-password', 'email', 'sitemap.xml', 'robots.txt', 'about', 'contact', 'terms', 'privacy', 'llms.txt'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:40',
                'alpha_dash',
                Rule::notIn($reservedUsernames),
                'unique:users,username',
            ],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'headline' => ['nullable', 'string', 'max:120'],
        ]);

        $defaultTheme = Theme::where('is_active', true)->orderBy('sort_order')->first();
        $freePlan = SubscriptionPlan::where('slug', 'free')->first();

        $user = User::create([
            'name' => $validated['name'],
            'username' => Str::lower($validated['username']),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'is_active' => true,
            'plan_id' => $freePlan?->id,
            'selected_theme_id' => $defaultTheme?->id,
        ]);

        Portfolio::create([
            'user_id' => $user->id,
            'full_name' => $user->name,
            'headline' => ($validated['headline'] ?? null) ?: 'Software Developer',
            'typed_titles' => (($validated['headline'] ?? null) ?: 'Software Developer') . ', Problem Solver',
            'short_bio' => 'Passionate professional building modern digital experiences.',
            'about_title' => ($validated['headline'] ?? null) ?: 'Software Developer',
            'about_subtitle' => 'Welcome to my portfolio.',
            'about_description' => 'Update your bio, skills, experience, projects, and more from your dashboard.',
            'email' => $user->email,
            'profile_image' => 'assets/img/IMG_20220825_202454_1.jpg',
            'hero_image' => 'assets/img/IMG_20210110_091702.png',
            'primary_color' => '#149ddd',
            'secondary_color' => '#173b6c',
            'font_family' => 'Open Sans',
            'is_published' => true,
        ]);

        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            // Do not block registration if SMTP is unreachable in offline/test environments
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Welcome! Your portfolio is live at /' . $user->username);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // --- Forgot & Reset Password ---
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(string $token): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // --- Email Verification ---
    public function verifyNotice(): View
    {
        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        return redirect()->route('dashboard')->with('success', 'Your email address has been verified.');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }
}
