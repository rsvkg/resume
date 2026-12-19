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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPortfolioController extends Controller
{
    public function landing(Request $request): Response
    {
        $themes = Theme::where('is_active', true)->orderBy('sort_order')->get();
        $featuredUsers = User::with(['portfolio', 'selectedTheme'])
            ->where('is_active', true)
            ->where('role', 'user')
            ->whereHas('portfolio', fn ($q) => $q->where('is_published', true))
            ->take(6)
            ->get();

        $linkHeader = implode(', ', [
            '<' . url('/llms.txt') . '>; rel="alternate"; type="text/plain"',
            '<' . url('/') . '>; rel="alternate"; type="text/markdown"',
            '<' . url('/.well-known/mcp/server-card.json') . '>; rel="service-desc"; type="application/json"',
        ]);

        $accept = strtolower((string) $request->headers->get('Accept', ''));
        if (str_contains($accept, 'text/markdown')) {
            $themeList = $themes->map(fn ($t) => "- **{$t->name}** (`{$t->slug}`) — " . ($t->is_premium ? 'Pro' : 'Free'))->implode("\n");
            $featuredList = $featuredUsers->map(fn ($u) => "- [{$u->portfolio->full_name}](/" . $u->username . ") — {$u->portfolio->headline}")->implode("\n");

            $md = <<<MD
# PortfolioHub — Make your work impossible to ignore

Build a dynamic multi-user developer portfolio, A4 PDF/DOCX resume, QR code, and AI career intelligence profile.

- **Website:** {url}
- **Contact:** mailto:contact@portfoliohub.astrosvia.com
- **Key Pages:** [About](/about) | [Contact](/contact) | [Terms](/terms) | [Privacy](/privacy) | [Register](/register) | [Login](/login)
- **Machine-Readable:** [llms.txt](/llms.txt) | [Sitemap](/sitemap.xml) | [MCP Server Card](/.well-known/mcp/server-card.json)

## Portfolio Themes ({$themes->count()})
{$themeList}

## Featured Portfolios
{$featuredList}
MD;
            $md = str_replace('{url}', url('/'), $md);

            return response($md, 200, [
                'Content-Type' => 'text/markdown; charset=utf-8',
                'Vary' => 'Accept',
                'Link' => $linkHeader,
            ]);
        }

        return response()
            ->view('welcome', compact('themes', 'featuredUsers'))
            ->header('Vary', 'Accept')
            ->header('Link', $linkHeader);
    }

    public function about(): View
    {
        $themesCount = Theme::where('is_active', true)->count();
        return view('pages.about', compact('themesCount'));
    }

    public function contactPage(): View
    {
        return view('pages.contact');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function llmsTxt(): Response
    {
        $themes = Theme::where('is_active', true)->orderBy('sort_order')->get();
        $featuredUsers = User::with('portfolio')
            ->where('is_active', true)
            ->where('role', 'user')
            ->whereHas('portfolio', fn ($q) => $q->where('is_published', true))
            ->take(10)
            ->get();

        $lines = [
            '# PortfolioHub',
            '',
            '> Dynamic multi-user portfolio builder, A4 PDF/DOCX resume generator, and AI career intelligence platform.',
            '',
            '## Key Pages',
            '- [Homepage](' . url('/') . '): Platform overview, features, and theme showcase',
            '- [About](' . route('page.about') . '): About PortfolioHub and its capabilities',
            '- [Contact](' . route('page.contact') . '): Support and business contact details (contact@portfoliohub.astrosvia.com)',
            '- [Terms of Service](' . route('page.terms') . '): Platform terms and conditions',
            '- [Privacy Policy](' . route('page.privacy') . '): Data protection and privacy policy',
            '- [Create Portfolio](' . route('register') . '): Free account registration',
            '- [Sign In](' . route('login') . '): User and admin login',
            '',
            '## Machine-Readable Endpoints',
            '- [Sitemap](' . route('seo.sitemap') . '): XML sitemap of public pages and published portfolios',
            '- [MCP Server Card](' . route('mcp.server-card') . '): SEP-1649 MCP server metadata',
            '',
            '## Available Themes (' . $themes->count() . ')',
        ];

        foreach ($themes as $theme) {
            $lines[] = '- ' . $theme->name . ' (' . ($theme->is_premium ? 'Pro' : 'Free') . ')';
        }

        if ($featuredUsers->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '## Featured Public Portfolios';
            foreach ($featuredUsers as $u) {
                $lines[] = '- [' . ($u->portfolio?->full_name ?? $u->name) . '](' . route('portfolio.show', $u->username) . ')';
            }
        }

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function mcpServerCard(): JsonResponse
    {
        return response()->json([
            '$schema' => 'https://modelcontextprotocol.io/schemas/server-card/v1',
            'name' => 'PortfolioHub',
            'version' => '1.0.0',
            'description' => 'Multi-user portfolio platform, A4 PDF/DOCX resume builder, and AI career intelligence.',
            'endpoint' => url('/'),
            'serverInfo' => [
                'name' => 'PortfolioHub',
                'version' => '1.0.0',
            ],
            'transport' => [
                'type' => 'webmcp',
                'url' => url('/'),
            ],
            'capabilities' => [
                'tools' => ['listChanged' => false],
                'resources' => ['subscribe' => false],
            ],
            'tools' => [
                [
                    'name' => 'list_portfolio_themes',
                    'description' => 'List all active PortfolioHub portfolio themes and their tiers.',
                    'inputSchema' => ['type' => 'object', 'properties' => new \stdClass()],
                ],
                [
                    'name' => 'get_platform_info',
                    'description' => 'Get PortfolioHub platform capabilities, public pages, and contact details.',
                    'inputSchema' => ['type' => 'object', 'properties' => new \stdClass()],
                ],
            ],
            'resources' => [
                [
                    'uri' => url('/llms.txt'),
                    'name' => 'llms.txt',
                    'mimeType' => 'text/plain',
                ],
                [
                    'uri' => url('/sitemap.xml'),
                    'name' => 'sitemap.xml',
                    'mimeType' => 'application/xml',
                ],
            ],
        ], 200, [
            'Access-Control-Allow-Origin' => '*',
        ]);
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
        $content = implode("\n", [
            'User-agent: *',
            'Content-Signal: search=yes, ai-train=no',
            'Allow: /',
            'Disallow: /dashboard',
            'Disallow: /admin',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
            '',
        ]);
        return response($content, 200)->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
