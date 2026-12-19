<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Portfolio;
use App\Models\ProfileStat;
use App\Models\Project;
use App\Models\Resume;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Testimonial;
use App\Models\Theme;
use App\Services\ImageOptimizer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user()->load([
            'portfolio',
            'resumes.versions',
            'selectedTheme',
            'plan',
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
        ]);

        if (!$user->portfolio) {
            Portfolio::create([
                'user_id' => $user->id,
                'full_name' => $user->name,
                'headline' => 'Portfolio Owner',
                'email' => $user->email,
                'primary_color' => '#149ddd',
                'secondary_color' => '#173b6c',
                'font_family' => 'Open Sans',
                'is_published' => false,
            ]);
            $user->load('portfolio');
        }

        $themes = Theme::where('is_active', true)->orderBy('sort_order')->get();
        $resumeId = $request->integer('resume_id') ?: null;
        $resume = Resume::forUser($user, $resumeId);
        $user->load('resumes.versions');
        $tab = $request->query('tab', 'overview');

        // Contact filtering
        $msgQuery = $user->contactMessages();
        if ($request->filled('msg_q')) {
            $q = '%' . $request->string('msg_q')->toString() . '%';
            $msgQuery->where(function ($sub) use ($q) {
                $sub->where('sender_name', 'like', $q)
                    ->orWhere('sender_email', 'like', $q)
                    ->orWhere('subject', 'like', $q);
            });
        }
        if ($request->filled('msg_status')) {
            $msgQuery->where('status', $request->string('msg_status')->toString());
        }
        $messages = $msgQuery->get();

        // Analytics
        $from = $request->filled('from') ? Carbon::parse($request->string('from')->toString())->startOfDay() : now()->subDays(29)->startOfDay();
        $to = $request->filled('to') ? Carbon::parse($request->string('to')->toString())->endOfDay() : now()->endOfDay();

        $analytics = [
            'daily_views' => $user->portfolioViews()->where('viewed_at', '>=', now()->startOfDay())->count(),
            'weekly_views' => $user->portfolioViews()->where('viewed_at', '>=', now()->subDays(7))->count(),
            'monthly_views' => $user->portfolioViews()->where('viewed_at', '>=', now()->subDays(30))->count(),
            'range_views' => $user->portfolioViews()->whereBetween('viewed_at', [$from, $to])->count(),
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'top_referrers' => $user->portfolioViews()
                ->select('referrer', DB::raw('COUNT(*) as total'))
                ->whereNotNull('referrer')
                ->groupBy('referrer')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'daily_series' => collect(range(6, 0))->map(function (int $daysAgo) use ($user) {
                $day = now()->subDays($daysAgo);
                return [
                    'label' => $day->format('M d'),
                    'count' => $user->portfolioViews()->whereDate('viewed_at', $day->toDateString())->count(),
                ];
            }),
        ];

        return view('dashboard.index', compact('user', 'themes', 'resume', 'tab', 'messages', 'analytics'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $portfolio = $user->portfolio;

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:120'],
            'typed_titles' => ['nullable', 'string', 'max:255'],
            'short_bio' => ['nullable', 'string', 'max:1000'],
            'about_title' => ['nullable', 'string', 'max:120'],
            'about_subtitle' => ['nullable', 'string', 'max:255'],
            'about_description' => ['nullable', 'string', 'max:3000'],
            'resume_summary' => ['nullable', 'string', 'max:1500'],
            'birthday' => ['nullable', 'string', 'max:60'],
            'age' => ['nullable', 'string', 'max:20'],
            'degree' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:191'],
            'website' => ['nullable', 'string', 'max:191'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'map_embed_url' => ['nullable', 'url', 'max:1000'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'custom_domain' => ['nullable', 'string', 'max:191'],
            'profile_image' => ['nullable', 'image', 'max:6144'],
            'hero_image' => ['nullable', 'image', 'max:6144'],
            'og_image' => ['nullable', 'image', 'max:6144'],
            'resume_pdf' => ['nullable', 'mimes:pdf', 'max:5120'],
        ]);

        if (!empty($validated['map_embed_url']) && !Portfolio::isTrustedMapUrl($validated['map_embed_url'])) {
            return back()->withErrors(['map_embed_url' => 'Only HTTPS Google Maps embed URLs (www.google.com or maps.google.com) are allowed.'])->withInput();
        }

        if (!empty($validated['custom_domain']) && $user->plan && !$user->plan->custom_domain) {
            return back()->withErrors(['custom_domain' => "Custom domain requires a Pro or Enterprise plan (current plan: {$user->plan->name})."])->withInput();
        }

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = ImageOptimizer::storeOptimized($request->file('profile_image'), 'portfolios/profiles', 500, 500, 84);
        } else {
            unset($validated['profile_image']);
        }

        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = ImageOptimizer::storeOptimized($request->file('hero_image'), 'portfolios/heroes', 1600, 900, 82);
        } else {
            unset($validated['hero_image']);
        }

        if ($request->hasFile('og_image')) {
            $validated['og_image'] = ImageOptimizer::storeOptimized($request->file('og_image'), 'portfolios/og', 1200, 630, 82);
        } else {
            unset($validated['og_image']);
        }

        if ($request->hasFile('resume_pdf')) {
            if ($portfolio->resume_pdf && Storage::disk('public')->exists($portfolio->resume_pdf)) {
                Storage::disk('public')->delete($portfolio->resume_pdf);
            }
            $validated['resume_pdf'] = $request->file('resume_pdf')->store('portfolios/resumes', 'public');
        } else {
            unset($validated['resume_pdf']);
        }

        foreach (['show_facts', 'show_portfolio', 'show_services', 'show_certifications', 'show_awards', 'show_testimonials', 'show_contact_form'] as $toggle) {
            $validated[$toggle] = $request->boolean($toggle);
        }

        $portfolio->update($validated);
        $user->update(['name' => $validated['full_name']]);

        return redirect()->route('dashboard', ['tab' => 'profile'])->with('success', 'Profile and portfolio details updated.');
    }

    public function updateAppearance(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'selected_theme_id' => ['required', 'exists:themes,id'],
            'primary_color' => ['required', 'string', 'max:20'],
            'secondary_color' => ['required', 'string', 'max:20'],
            'font_family' => ['required', 'string', 'max:60'],
        ]);

        $theme = Theme::where('id', $validated['selected_theme_id'])->where('is_active', true)->firstOrFail();

        if ($theme->is_premium && $user->plan && !$user->plan->premium_themes) {
            return back()->withErrors(['selected_theme_id' => "Theme '{$theme->name}' requires a Pro or Enterprise plan (current plan: {$user->plan->name})."]);
        }

        $user->update(['selected_theme_id' => $theme->id]);
        $user->portfolio->update([
            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'font_family' => $validated['font_family'],
        ]);

        return redirect()->route('dashboard', ['tab' => 'themes'])->with('success', 'Theme and appearance saved.');
    }

    public function togglePublish(): RedirectResponse
    {
        $portfolio = Auth::user()->portfolio;
        $portfolio->update(['is_published' => !$portfolio->is_published]);

        $state = $portfolio->is_published ? 'published' : 'unpublished';
        return back()->with('success', "Portfolio is now {$state}.");
    }

    // --- Skills ---
    public function storeSkill(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->plan && $user->skills()->count() >= $user->plan->max_skills) {
            return back()->withErrors(['plan' => "You have reached the maximum of {$user->plan->max_skills} skills on the {$user->plan->name} plan. Please upgrade."]);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'category' => ['nullable', 'string', 'max:60'],
        ]);
        $user->skills()->create($data + ['category' => $data['category'] ?? 'Technical']);
        return redirect()->route('dashboard', ['tab' => 'skills'])->with('success', 'Skill added.');
    }

    public function updateSkill(Request $request, Skill $skill): RedirectResponse
    {
        abort_if($skill->user_id !== Auth::id(), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'percentage' => ['required', 'integer', 'min:1', 'max:100'],
            'category' => ['nullable', 'string', 'max:60'],
        ]);
        $skill->update($data);
        return redirect()->route('dashboard', ['tab' => 'skills'])->with('success', 'Skill updated.');
    }

    public function destroySkill(Skill $skill): RedirectResponse
    {
        abort_if($skill->user_id !== Auth::id(), 403);
        $skill->delete();
        return redirect()->route('dashboard', ['tab' => 'skills'])->with('success', 'Skill deleted.');
    }

    // --- Experiences ---
    private function validateExperience(Request $request): array
    {
        $data = $request->validate([
            'role' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'start_date' => ['nullable', 'string', 'max:40'],
            'end_date' => ['nullable', 'string', 'max:40'],
            'is_current' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:3000'],
            'skills_used' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_current'] = $request->boolean('is_current');
        return $data;
    }

    public function storeExperience(Request $request): RedirectResponse
    {
        Auth::user()->experiences()->create($this->validateExperience($request));
        return redirect()->route('dashboard', ['tab' => 'resume'])->with('success', 'Experience added.');
    }

    public function updateExperience(Request $request, Experience $experience): RedirectResponse
    {
        abort_if($experience->user_id !== Auth::id(), 403);
        $experience->update($this->validateExperience($request));
        return redirect()->route('dashboard', ['tab' => 'resume'])->with('success', 'Experience updated.');
    }

    public function destroyExperience(Experience $experience): RedirectResponse
    {
        abort_if($experience->user_id !== Auth::id(), 403);
        $experience->delete();
        return redirect()->route('dashboard', ['tab' => 'resume'])->with('success', 'Experience removed.');
    }

    // --- Educations ---
    private function validateEducation(Request $request): array
    {
        return $request->validate([
            'degree' => ['required', 'string', 'max:120'],
            'institution' => ['required', 'string', 'max:191'],
            'start_year' => ['nullable', 'string', 'max:20'],
            'end_year' => ['nullable', 'string', 'max:20'],
            'grade' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:1500'],
        ]);
    }

    public function storeEducation(Request $request): RedirectResponse
    {
        Auth::user()->educations()->create($this->validateEducation($request));
        return redirect()->route('dashboard', ['tab' => 'resume'])->with('success', 'Education added.');
    }

    public function updateEducation(Request $request, Education $education): RedirectResponse
    {
        abort_if($education->user_id !== Auth::id(), 403);
        $education->update($this->validateEducation($request));
        return redirect()->route('dashboard', ['tab' => 'resume'])->with('success', 'Education updated.');
    }

    public function destroyEducation(Education $education): RedirectResponse
    {
        abort_if($education->user_id !== Auth::id(), 403);
        $education->delete();
        return redirect()->route('dashboard', ['tab' => 'resume'])->with('success', 'Education removed.');
    }

    // --- Projects ---
    private function validateProject(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:40'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = ImageOptimizer::storeOptimized($request->file('image'), 'portfolios/projects', 1000, 800, 82);
        } else {
            unset($data['image']);
        }
        return $data;
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->plan && $user->projects()->count() >= $user->plan->max_projects) {
            return back()->withErrors(['plan' => "You have reached the maximum of {$user->plan->max_projects} projects on the {$user->plan->name} plan. Please upgrade."]);
        }
        $user->projects()->create($this->validateProject($request));
        return redirect()->route('dashboard', ['tab' => 'projects'])->with('success', 'Project added.');
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        abort_if($project->user_id !== Auth::id(), 403);
        $project->update($this->validateProject($request));
        return redirect()->route('dashboard', ['tab' => 'projects'])->with('success', 'Project updated.');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        abort_if($project->user_id !== Auth::id(), 403);
        $project->delete();
        return redirect()->route('dashboard', ['tab' => 'projects'])->with('success', 'Project deleted.');
    }

    // --- Services ---
    private function validateService(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        $data['icon'] = $data['icon'] ?: 'bi-briefcase';
        return $data;
    }

    public function storeService(Request $request): RedirectResponse
    {
        Auth::user()->services()->create($this->validateService($request));
        return redirect()->route('dashboard', ['tab' => 'services'])->with('success', 'Service added.');
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        abort_if($service->user_id !== Auth::id(), 403);
        $service->update($this->validateService($request));
        return redirect()->route('dashboard', ['tab' => 'services'])->with('success', 'Service updated.');
    }

    public function destroyService(Service $service): RedirectResponse
    {
        abort_if($service->user_id !== Auth::id(), 403);
        $service->delete();
        return redirect()->route('dashboard', ['tab' => 'services'])->with('success', 'Service deleted.');
    }

    // --- Certifications & Awards ---
    private function validateCertification(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'issuer' => ['required', 'string', 'max:150'],
            'issue_date' => ['nullable', 'string', 'max:40'],
            'credential_id' => ['nullable', 'string', 'max:100'],
            'credential_url' => ['nullable', 'url', 'max:255'],
        ]);
    }

    public function storeCertification(Request $request): RedirectResponse
    {
        Auth::user()->certifications()->create($this->validateCertification($request));
        return redirect()->route('dashboard', ['tab' => 'credentials'])->with('success', 'Certification added.');
    }

    public function updateCertification(Request $request, Certification $certification): RedirectResponse
    {
        abort_if($certification->user_id !== Auth::id(), 403);
        $certification->update($this->validateCertification($request));
        return redirect()->route('dashboard', ['tab' => 'credentials'])->with('success', 'Certification updated.');
    }

    public function destroyCertification(Certification $certification): RedirectResponse
    {
        abort_if($certification->user_id !== Auth::id(), 403);
        $certification->delete();
        return redirect()->route('dashboard', ['tab' => 'credentials'])->with('success', 'Certification deleted.');
    }

    private function validateAward(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'issuer' => ['nullable', 'string', 'max:150'],
            'award_date' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    public function storeAward(Request $request): RedirectResponse
    {
        Auth::user()->awards()->create($this->validateAward($request));
        return redirect()->route('dashboard', ['tab' => 'credentials'])->with('success', 'Award added.');
    }

    public function updateAward(Request $request, Award $award): RedirectResponse
    {
        abort_if($award->user_id !== Auth::id(), 403);
        $award->update($this->validateAward($request));
        return redirect()->route('dashboard', ['tab' => 'credentials'])->with('success', 'Award updated.');
    }

    public function destroyAward(Award $award): RedirectResponse
    {
        abort_if($award->user_id !== Auth::id(), 403);
        $award->delete();
        return redirect()->route('dashboard', ['tab' => 'credentials'])->with('success', 'Award deleted.');
    }

    // --- Testimonials, Social Links, Stats ---
    public function storeTestimonial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:1500'],
        ]);
        Auth::user()->testimonials()->create($data);
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Testimonial added.');
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial): RedirectResponse
    {
        abort_if($testimonial->user_id !== Auth::id(), 403);
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:1500'],
        ]);
        $testimonial->update($data);
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Testimonial updated.');
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        abort_if($testimonial->user_id !== Auth::id(), 403);
        $testimonial->delete();
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Testimonial deleted.');
    }

    public function storeSocial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'platform' => ['required', 'string', 'max:40'],
            'url' => ['required', 'url', 'max:255'],
        ]);
        $data['icon_class'] = SocialLink::defaultIconFor($data['platform']);
        Auth::user()->socialLinks()->create($data);
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Social link added.');
    }

    public function updateSocial(Request $request, SocialLink $social): RedirectResponse
    {
        abort_if($social->user_id !== Auth::id(), 403);
        $data = $request->validate([
            'platform' => ['required', 'string', 'max:40'],
            'url' => ['required', 'url', 'max:255'],
        ]);
        $data['icon_class'] = SocialLink::defaultIconFor($data['platform']);
        $social->update($data);
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Social link updated.');
    }

    public function destroySocial(SocialLink $social): RedirectResponse
    {
        abort_if($social->user_id !== Auth::id(), 403);
        $social->delete();
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Social link removed.');
    }

    public function storeStat(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'value' => ['required', 'integer', 'min:0'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        $data['icon'] = $data['icon'] ?: 'bi-emoji-smile';
        Auth::user()->profileStats()->create($data);
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Stat added.');
    }

    public function updateStat(Request $request, ProfileStat $stat): RedirectResponse
    {
        abort_if($stat->user_id !== Auth::id(), 403);
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'value' => ['required', 'integer', 'min:0'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);
        $data['icon'] = $data['icon'] ?: 'bi-emoji-smile';
        $stat->update($data);
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Stat updated.');
    }

    public function destroyStat(ProfileStat $stat): RedirectResponse
    {
        abort_if($stat->user_id !== Auth::id(), 403);
        $stat->delete();
        return redirect()->route('dashboard', ['tab' => 'socials'])->with('success', 'Stat removed.');
    }

    // --- Messages ---
    public function markMessageRead(ContactMessage $message): RedirectResponse
    {
        abort_if($message->user_id !== Auth::id(), 403);
        $message->update(['is_read' => !$message->is_read]);
        return redirect()->route('dashboard', ['tab' => 'messages'])->with('success', 'Message read status updated.');
    }

    public function updateMessage(Request $request, ContactMessage $message): RedirectResponse
    {
        abort_if($message->user_id !== Auth::id(), 403);
        $data = $request->validate([
            'status' => ['required', 'in:new,replied,archived'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $message->update($data + ['is_read' => true]);
        return redirect()->route('dashboard', ['tab' => 'messages'])->with('success', 'Message updated.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        abort_if($message->user_id !== Auth::id(), 403);
        $message->delete();
        return redirect()->route('dashboard', ['tab' => 'messages'])->with('success', 'Message deleted.');
    }
}
