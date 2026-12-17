<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\PortfolioView;
use App\Models\Resume;
use App\Models\Theme;
use App\Models\User;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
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
            $ref = $request->headers->get('referer');
            $refHost = $ref ? (parse_url($ref, PHP_URL_HOST) ?: substr($ref, 0, 120)) : 'Direct';
            PortfolioView::create([
                'user_id' => $user->id,
                'ip_address' => null, // Privacy-conscious: do not store raw visitor IP
                'user_agent' => substr((string) $request->userAgent(), 0, 120),
                'referrer' => $refHost,
                'section_viewed' => $request->query('section', 'overview'),
                'viewed_at' => now(),
            ]);
        }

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
        if ($request->filled('website_hp')) {
            return back()->with('contact_success', 'Thank you!');
        }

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
            'status' => 'new',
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

        if (Auth::id() !== $user->id) {
            $portfolio->increment('resume_downloads_count');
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

    public function qrCode(Request $request, string $username): Response
    {
        $user = User::with('portfolio')->where('username', strtolower($username))->where('is_active', true)->firstOrFail();
        $url = route('portfolio.show', $user->username);
        $download = $request->boolean('download');

        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'scale' => 8,
            'outputBase64' => false,
        ]);

        $png = (new QRCode($options))->render($url);

        $headers = ['Content-Type' => 'image/png'];
        if ($download) {
            $headers['Content-Disposition'] = 'attachment; filename="' . $user->username . '-portfolio-qr.png"';
        }

        return response($png, 200, $headers);
    }

    public function sitemap(): Response
    {
        $users = User::where('is_active', true)
            ->where('role', 'user')
            ->whereHas('portfolio', fn ($q) => $q->where('is_published', true))
            ->get(['username', 'updated_at']);

        return response()->view('seo.sitemap', compact('users'))->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /dashboard\nDisallow: /admin\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
