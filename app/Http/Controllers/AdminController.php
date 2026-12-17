<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Portfolio;
use App\Models\PortfolioView;
use App\Models\SubscriptionPlan;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'analytics');

        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'active_users' => User::where('role', 'user')->where('is_active', true)->count(),
            'published_portfolios' => Portfolio::where('is_published', true)->count(),
            'total_views' => Portfolio::sum('views_count'),
            'total_downloads' => Portfolio::sum('resume_downloads_count'),
            'total_messages' => ContactMessage::count(),
        ];

        $userQuery = User::with(['portfolio', 'selectedTheme', 'plan', 'resumes'])
            ->withCount(['skills', 'projects', 'experiences'])
            ->where('role', 'user');

        if ($request->filled('q')) {
            $q = '%' . $request->string('q')->toString() . '%';
            $userQuery->where(function ($sub) use ($q) {
                $sub->where('name', 'like', $q)
                    ->orWhere('username', 'like', $q)
                    ->orWhere('email', 'like', $q);
            });
        }
        if ($request->filled('status')) {
            $userQuery->where('is_active', $request->string('status')->toString() === 'active');
        }
        if ($request->filled('plan_id')) {
            $userQuery->where('plan_id', $request->integer('plan_id'));
        }

        $users = $userQuery->latest()->paginate(12)->withQueryString();

        $themes = Theme::withCount('users')->orderBy('sort_order')->get();
        $plans = SubscriptionPlan::withCount('users')->get();
        $recentViews = PortfolioView::with('user')->latest('viewed_at')->take(10)->get();

        return view('admin.index', compact('tab', 'stats', 'users', 'themes', 'plans', 'recentViews'));
    }

    public function toggleUserStatus(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot deactivate an administrator.');
        }

        $user->update(['is_active' => !$user->is_active]);
        return redirect()->route('admin.dashboard', ['tab' => 'users'])->with('success', "User {$user->username} status updated.");
    }

    public function updateUserPlan(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['plan_id' => ['nullable', 'exists:subscription_plans,id']]);
        $user->update($data);
        return redirect()->route('admin.dashboard', ['tab' => 'users'])->with('success', "Plan updated for {$user->username}.");
    }

    public function togglePortfolioPublish(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->update(['is_published' => !$portfolio->is_published]);
        return redirect()->route('admin.dashboard', ['tab' => 'portfolios'])->with('success', 'Portfolio visibility updated.');
    }

    public function toggleThemeStatus(Theme $theme): RedirectResponse
    {
        $theme->update(['is_active' => !$theme->is_active]);
        return redirect()->route('admin.dashboard', ['tab' => 'themes'])->with('success', "Theme {$theme->name} updated.");
    }

    public function toggleThemePremium(Theme $theme): RedirectResponse
    {
        $theme->update(['is_premium' => !$theme->is_premium]);
        return redirect()->route('admin.dashboard', ['tab' => 'themes'])->with('success', "Theme {$theme->name} tier updated.");
    }

    public function storePlan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:80', 'unique:subscription_plans,slug'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'string', 'max:30'],
            'max_projects' => ['required', 'integer', 'min:1'],
            'max_skills' => ['required', 'integer', 'min:1'],
            'premium_themes' => ['nullable', 'boolean'],
        ]);
        $data['premium_themes'] = $request->boolean('premium_themes');
        $data['is_active'] = true;

        SubscriptionPlan::create($data);
        return redirect()->route('admin.dashboard', ['tab' => 'plans'])->with('success', 'Subscription plan created.');
    }

    public function togglePlanStatus(SubscriptionPlan $plan): RedirectResponse
    {
        $plan->update(['is_active' => !$plan->is_active]);
        return redirect()->route('admin.dashboard', ['tab' => 'plans'])->with('success', "Plan {$plan->name} status updated.");
    }
}
