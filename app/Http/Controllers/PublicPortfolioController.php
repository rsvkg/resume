<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\PortfolioView;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPortfolioController extends Controller
{
    public function landing(): View
    {
        $themes = Theme::where('is_active', true)->orderBy('sort_order')->get();
        $featuredUsers = User::with(['portfolio', 'selectedTheme'])
            ->where('is_active', true)
            ->where('role', 'user')
            ->whereHas('portfolio', fn ($q) => $q->where('is_published', true))
            ->take(6)
            ->get();

        return view('welcome', compact('themes', 'featuredUsers'));
    }

    public function show(Request $request, string $username): View
    {
        $user = User::with([
            'portfolio',
            'selectedTheme',
            'skills',
            'experiences',
            'educations',
            'projects',
            'services',
            'certifications',
            'awards',
            'testimonials',
            'socialLinks',
            'profileStats',
        ])->where('username', strtolower($username))->firstOrFail();

        $portfolio = $user->portfolio;
        $isOwnerPreview = Auth::check() && Auth::id() === $user->id && $request->boolean('preview');

        if (!$user->is_active || !$portfolio || (!$portfolio->is_published && !$isOwnerPreview)) {
            abort(404);
        }

        if (!$isOwnerPreview) {
            $portfolio->increment('views_count');
            PortfolioView::create([
                'user_id' => $user->id,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 250),
                'viewed_at' => now(),
            ]);
        }

        // Allow theme preview via ?theme=slug for owner
        $theme = $user->selectedTheme;
        if ($isOwnerPreview && $request->filled('theme')) {
            $previewTheme = Theme::where('slug', $request->string('theme'))->where('is_active', true)->first();
            if ($previewTheme) {
                $theme = $previewTheme;
            }
        }

        $viewName = ($theme && $theme->is_active && view()->exists($theme->view_name))
            ? $theme->view_name
            : 'themes.iportfolio-classic';

        return view($viewName, [
            'user' => $user,
            'portfolio' => $portfolio,
            'theme' => $theme,
            'isPreview' => $isOwnerPreview,
        ]);
    }

    public function sendContact(Request $request, string $username): RedirectResponse
    {
        $user = User::where('username', strtolower($username))->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191'],
            'subject' => ['required', 'string', 'max:191'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create([
            'user_id' => $user->id,
            'sender_name' => $validated['name'],
            'sender_email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return back()->with('contact_success', 'Your message has been sent to ' . ($user->portfolio?->full_name ?? $user->name) . '. Thank you!');
    }

    public function downloadResume(string $username): StreamedResponse|RedirectResponse
    {
        $user = User::with('portfolio')->where('username', strtolower($username))->where('is_active', true)->firstOrFail();
        $pdf = $user->portfolio?->resume_pdf;

        if (!$pdf || !Storage::disk('public')->exists($pdf)) {
            abort(404, 'Resume PDF not uploaded.');
        }

        return Storage::disk('public')->download($pdf, $user->username . '-resume.pdf');
    }
}
