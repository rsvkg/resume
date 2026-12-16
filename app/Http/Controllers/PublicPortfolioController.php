<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\PortfolioView;
use App\Models\Resume;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
            'resume',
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

    public function downloadResume(string $username): StreamedResponse|Response
    {
        $user = User::with(['portfolio', 'resume'])->where('username', strtolower($username))->where('is_active', true)->firstOrFail();
        $portfolio = $user->portfolio;
        $resume = $user->resume;

        if (!$portfolio || (!$portfolio->is_published && Auth::id() !== $user->id)) {
            abort(404);
        }

        if ($resume && !$resume->show_download_button && Auth::id() !== $user->id) {
            abort(403, 'Resume download is disabled by the portfolio owner.');
        }

        if ($resume && $resume->public_resume_source === 'uploaded' && $resume->uploaded_file_path && Storage::disk('local')->exists($resume->uploaded_file_path)) {
            return Storage::disk('local')->download($resume->uploaded_file_path, $resume->uploaded_file_name);
        }

        if ($portfolio->resume_pdf && Storage::disk('public')->exists($portfolio->resume_pdf) && (!$resume || $resume->public_resume_source === 'uploaded')) {
            return Storage::disk('public')->download($portfolio->resume_pdf, $user->username . '-resume.pdf');
        }

        $resume = $resume ?? Resume::forUser($user);
        return ResumeController::buildPdf($user, $resume)->download($user->username . '-resume.pdf');
    }
}
