<?php

namespace App\Http\Controllers;

use App\Models\CareerAnalysis;
use App\Models\CareerAssistantMessage;
use App\Models\CareerMarketSource;
use App\Models\CareerPreference;
use App\Models\JobMarketSnapshot;
use App\Models\JobRecommendation;
use App\Models\Resume;
use App\Models\ResumeAnalysisResult;
use App\Models\SavedJob;
use App\Models\User;
use App\Services\Career\AiProviderService;
use App\Services\Career\CareerIntelligenceService;
use App\Services\Career\CvTextExtractor;
use App\Services\Career\JobRecommendationService;
use App\Services\Career\ResumeAnalyzerService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CareerIntelligenceController extends Controller
{
    public function index(Request $request, CareerIntelligenceService $careerService): View
    {
        $user = Auth::user()->load([
            'portfolio', 'plan', 'skills', 'resumes', 'careerPreference',
            'careerAnalyses.result', 'careerRecommendations', 'skillGapAnalyses',
            'learningRoadmaps', 'jobRecommendations', 'savedJobs', 'careerAssistantMessages',
        ]);

        $pref = CareerPreference::firstOrCreate(
            ['user_id' => $user->id],
            [
                'country' => 'India',
                'city' => $user->portfolio?->city ?: 'Bengaluru',
                'work_mode' => 'any',
                'salary_currency' => 'INR',
                'experience_level' => 'mid',
                'job_type' => 'full-time',
                'preferred_industry' => 'Software & IT',
                'target_role' => $user->portfolio?->headline ?: 'Laravel Developer',
            ]
        );

        $sub = $request->query('sub', 'dashboard');
        $tier = $this->planTier($user);
        $latestAnalysis = $user->careerAnalyses->first();
        $latestGap = $user->skillGapAnalyses->first();

        // Filter job recommendations
        $jobsQuery = $user->jobRecommendations();
        if ($request->filled('job_mode') && $request->string('job_mode')->toString() !== 'all') {
            $jobsQuery->where('work_mode', $request->string('job_mode')->toString());
        }
        if ($request->filled('job_city')) {
            $jobsQuery->where('location', 'like', '%' . $request->string('job_city')->toString() . '%');
        }
        $sort = $request->query('job_sort', 'match');
        if ($sort === 'latest') {
            $jobsQuery->orderByDesc('posted_at');
        } else {
            $jobsQuery->orderByDesc('match_percentage');
        }
        $jobLimit = $tier === 'free' ? 5 : 25;
        $jobs = $jobsQuery->take($jobLimit)->get();

        // Market intelligence snapshots
        $marketQuery = JobMarketSnapshot::with('source');
        if ($request->filled('mkt_city')) {
            $marketQuery->where('city', 'like', '%' . $request->string('mkt_city')->toString() . '%');
        }
        if ($request->filled('mkt_role')) {
            $marketQuery->where('role_title', 'like', '%' . $request->string('mkt_role')->toString() . '%');
        }
        $snapshots = $marketQuery->orderByDesc('demand_score')->get();
        $marketSources = CareerMarketSource::where('is_active', true)->get();

        // Career comparison
        $compareRoles = $request->input('compare_roles', ['Laravel Developer', 'Backend Engineer', 'Cloud / DevOps Engineer']);
        if (!is_array($compareRoles)) {
            $compareRoles = ['Laravel Developer', 'Backend Engineer', 'Cloud / DevOps Engineer'];
        }
        $comparison = $careerService->compareRoles($user, $compareRoles, $latestAnalysis);

        $availableRoles = array_keys(CareerIntelligenceService::ROLE_TAXONOMY);
        $indianCities = JobRecommendationService::INDIAN_CITIES;
        $analysisLimit = $this->analysisLimit($tier);

        return view('career.index', compact(
            'user', 'pref', 'sub', 'tier', 'latestAnalysis', 'latestGap',
            'jobs', 'snapshots', 'marketSources', 'comparison',
            'availableRoles', 'indianCities', 'analysisLimit'
        ));
    }

    public function analyze(
        Request $request,
        CvTextExtractor $extractor,
        AiProviderService $ai,
        ResumeAnalyzerService $analyzer,
        CareerIntelligenceService $careerService
    ): RedirectResponse {
        $user = Auth::user()->load('plan', 'resumes', 'careerPreference');
        $tier = $this->planTier($user);
        $limit = $this->analysisLimit($tier);

        if ($limit !== null && $user->careerAnalyses()->count() >= $limit) {
            return back()->withErrors(['plan' => "You have reached your {$limit} CV analyses limit on the {$tier} plan. Please upgrade to run more analyses."]);
        }

        $validated = $request->validate([
            'source_type' => ['required', 'in:profile,uploaded_resume,upload'],
            'resume_id' => ['nullable', 'integer'],
            'target_role' => ['nullable', 'string', 'max:120'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,docx', 'max:5120'],
            'ai_consent' => ['nullable', 'boolean'],
        ]);

        $pref = CareerPreference::firstOrCreate(['user_id' => $user->id]);
        if ($request->has('ai_consent')) {
            $pref->update(['ai_consent_given' => $request->boolean('ai_consent')]);
        }

        $rawText = '';
        $filename = null;
        $resumeId = null;

        if ($validated['source_type'] === 'upload') {
            $request->validate(['cv_file' => ['required', 'file', 'mimes:pdf,docx', 'max:5120']]);
            $file = $request->file('cv_file');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = $file->getClientOriginalName();
            $path = $file->store("career_uploads/{$user->id}", 'local');
            $rawText = $extractor->extractFromFile(Storage::disk('local')->path($path), $ext);
            Storage::disk('local')->delete($path);
        } elseif ($validated['source_type'] === 'uploaded_resume') {
            $resume = Resume::forUser($user, $request->integer('resume_id') ?: null);
            if (!$resume->uploaded_file_path || !Storage::disk('local')->exists($resume->uploaded_file_path)) {
                return back()->withErrors(['cv_file' => 'No uploaded resume file found for this profile.']);
            }
            $resumeId = $resume->id;
            $filename = $resume->uploaded_file_name;
            $rawText = $extractor->extractFromFile(Storage::disk('local')->path($resume->uploaded_file_path), (string) $resume->uploaded_file_type);
        } else {
            $rawText = $extractor->buildFromUserProfile($user);
            $filename = 'PortfolioHub Profile';
        }

        if (trim($rawText) === '') {
            return back()->withErrors(['cv_file' => 'Could not extract readable text from the selected source. Ensure the PDF/DOCX is text-based (not a scanned image) or add profile details first.']);
        }

        $provider = $ai->activeProvider((bool) $pref->ai_consent_given);
        $targetRole = $validated['target_role'] ?: ($pref->target_role ?: ($user->portfolio?->headline ?: 'Laravel Developer'));

        $analysis = $analyzer->analyze($user, $rawText, $validated['source_type'], $resumeId, $filename, $targetRole, $provider);
        $careerService->generateRecommendations($user, $analysis);
        $careerService->analyzeSkillGap($user, $targetRole, $analysis);

        return redirect()->route('career.index', ['sub' => 'ats'])->with('success', "CV analysis complete! Estimated ATS score: {$analysis->ats_score}/100.");
    }

    public function updateExtractedResult(Request $request, ResumeAnalysisResult $result): RedirectResponse
    {
        abort_if($result->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'extracted_name' => ['nullable', 'string', 'max:120'],
            'extracted_summary' => ['nullable', 'string', 'max:3000'],
            'total_experience_years' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'technical_skills_csv' => ['nullable', 'string', 'max:1000'],
            'soft_skills_csv' => ['nullable', 'string', 'max:500'],
        ]);

        $parseCsv = fn (?string $csv) => $csv ? array_values(array_filter(array_map('trim', explode(',', $csv)))) : [];

        $result->update([
            'extracted_name' => $data['extracted_name'] ?? $result->extracted_name,
            'extracted_summary' => $data['extracted_summary'] ?? $result->extracted_summary,
            'total_experience_years' => $data['total_experience_years'] ?? $result->total_experience_years,
            'technical_skills' => $request->has('technical_skills_csv') ? $parseCsv($data['technical_skills_csv'] ?? '') : $result->technical_skills,
            'soft_skills' => $request->has('soft_skills_csv') ? $parseCsv($data['soft_skills_csv'] ?? '') : $result->soft_skills,
        ]);

        return redirect()->route('career.index', ['sub' => 'analyzer'])->with('success', 'Extracted CV details updated.');
    }

    public function deleteAnalysis(CareerAnalysis $analysis): RedirectResponse
    {
        abort_if($analysis->user_id !== Auth::id(), 403);
        $analysis->delete();

        return redirect()->route('career.index', ['sub' => 'analyzer'])->with('success', 'Career analysis data deleted.');
    }

    public function savePreferences(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'country' => ['required', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'preferred_locations' => ['nullable', 'string', 'max:255'],
            'search_radius_km' => ['nullable', 'integer', 'min:5', 'max:500'],
            'work_mode' => ['required', 'in:any,remote,hybrid,onsite'],
            'expected_salary_min' => ['nullable', 'integer', 'min:0'],
            'expected_salary_max' => ['nullable', 'integer', 'min:0'],
            'experience_level' => ['required', 'in:entry,mid,senior,lead'],
            'job_type' => ['required', 'in:full-time,part-time,contract,internship'],
            'preferred_industry' => ['nullable', 'string', 'max:80'],
            'target_role' => ['nullable', 'string', 'max:120'],
            'ai_consent_given' => ['nullable', 'boolean'],
        ]);
        $data['search_radius_km'] = $data['search_radius_km'] ?? 50;
        $data['preferred_industry'] = $data['preferred_industry'] ?? 'Software & IT';
        $data['ai_consent_given'] = $request->boolean('ai_consent_given');

        CareerPreference::updateOrCreate(['user_id' => Auth::id()], $data);

        return back()->with('success', 'Location & career preferences saved.');
    }

    public function searchJobs(Request $request, JobRecommendationService $jobService): RedirectResponse
    {
        $user = Auth::user();
        $pref = CareerPreference::firstOrCreate(['user_id' => $user->id]);

        if ($request->filled('city')) {
            $pref->update([
                'city' => $request->string('city')->toString(),
                'work_mode' => $request->string('work_mode', $pref->work_mode)->toString(),
                'target_role' => $request->string('target_role', $pref->target_role)->toString(),
            ]);
        }

        $res = $jobService->fetchAndStore($user, $pref);
        if ($res['status'] === 'live') {
            return redirect()->route('career.index', ['sub' => 'jobs'])->with('success', "Fetched {$res['count']} live job listings via {$res['provider']}.");
        }

        return redirect()->route('career.index', ['sub' => 'jobs'])->with('warning', 'Live job API feed is unavailable or not configured. Showing market insights instead.');
    }

    public function saveJob(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'job_recommendation_id' => ['nullable', 'exists:job_recommendations,id'],
            'title' => ['required', 'string', 'max:180'],
            'company' => ['nullable', 'string', 'max:140'],
            'location' => ['nullable', 'string', 'max:140'],
            'salary_text' => ['nullable', 'string', 'max:100'],
            'source_name' => ['nullable', 'string', 'max:80'],
            'apply_url' => ['nullable', 'url', 'max:255'],
        ]);

        Auth::user()->savedJobs()->create($data + ['status' => 'saved']);

        return redirect()->route('career.index', ['sub' => 'saved'])->with('success', 'Job saved to your tracker.');
    }

    public function updateSavedJob(Request $request, SavedJob $savedJob): RedirectResponse
    {
        abort_if($savedJob->user_id !== Auth::id(), 403);
        $data = $request->validate([
            'status' => ['required', 'in:saved,applied,interviewing,archived'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);
        $savedJob->update($data);

        return redirect()->route('career.index', ['sub' => 'saved'])->with('success', 'Saved job updated.');
    }

    public function destroySavedJob(SavedJob $savedJob): RedirectResponse
    {
        abort_if($savedJob->user_id !== Auth::id(), 403);
        $savedJob->delete();

        return redirect()->route('career.index', ['sub' => 'saved'])->with('success', 'Saved job removed.');
    }

    public function generateSkillGap(Request $request, CareerIntelligenceService $careerService): RedirectResponse
    {
        $user = Auth::user()->load('plan', 'careerAnalyses.result');
        $tier = $this->planTier($user);
        if ($tier === 'free') {
            return back()->withErrors(['plan' => 'Detailed Skill Gap Analysis & Learning Roadmaps require a Pro or Enterprise plan.']);
        }

        $data = $request->validate(['target_role' => ['required', 'string', 'max:120']]);
        $careerService->analyzeSkillGap($user, $data['target_role'], $user->careerAnalyses->first());

        return redirect()->route('career.index', ['sub' => 'gaps'])->with('success', "Skill gap & 30/60/90/180-day roadmap generated for {$data['target_role']}.");
    }

    public function askAssistant(Request $request, AiProviderService $ai): RedirectResponse
    {
        $user = Auth::user()->load(['plan', 'skills', 'careerPreference', 'careerAnalyses', 'careerRecommendations', 'skillGapAnalyses']);
        $tier = $this->planTier($user);
        if ($tier !== 'premium') {
            return back()->withErrors(['plan' => 'AI Career Assistant requires an Enterprise (Premium) plan.']);
        }

        $data = $request->validate(['question' => ['required', 'string', 'max:600']]);
        $latestAnalysis = $user->careerAnalyses->first();
        $latestGap = $user->skillGapAnalyses->first();

        $context = [
            'skills' => $user->skills->pluck('name')->all(),
            'ats_score' => $latestAnalysis?->ats_score,
            'top_roles' => $user->careerRecommendations->pluck('role_title')->all(),
            'missing_skills' => $latestGap?->missing_skills ?? [],
            'preferred_city' => $user->careerPreference?->city,
        ];

        $reply = $ai->askAssistant($user, $data['question'], $context, (bool) ($user->careerPreference?->ai_consent_given));

        CareerAssistantMessage::create([
            'user_id' => $user->id,
            'question' => $data['question'],
            'answer' => $reply['answer'],
            'context_summary' => $context,
            'provider' => $reply['provider'],
        ]);

        return redirect()->route('career.index', ['sub' => 'assistant']);
    }

    public function downloadReportPdf(): Response|RedirectResponse
    {
        $user = Auth::user()->load([
            'portfolio', 'plan', 'skills', 'careerPreference',
            'careerAnalyses.result', 'careerRecommendations', 'skillGapAnalyses',
            'learningRoadmaps', 'jobRecommendations',
        ]);

        if ($this->planTier($user) !== 'premium') {
            return back()->withErrors(['plan' => 'Downloadable PDF Career Reports require an Enterprise (Premium) plan.']);
        }

        $latestAnalysis = $user->careerAnalyses->first();
        $latestGap = $user->skillGapAnalyses->first();
        $snapshots = JobMarketSnapshot::with('source')->orderByDesc('demand_score')->take(4)->get();

        $pdf = Pdf::loadView('career.report-pdf', compact('user', 'latestAnalysis', 'latestGap', 'snapshots'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($user->username . '-career-intelligence-report.pdf');
    }

    private function planTier(User $user): string
    {
        $slug = strtolower((string) ($user->plan?->slug ?? 'free'));
        if ($slug === 'enterprise' || ($user->plan && $user->plan->price >= 20)) {
            return 'premium';
        }
        if ($slug === 'pro' || ($user->plan && $user->plan->premium_themes)) {
            return 'pro';
        }
        return 'free';
    }

    private function analysisLimit(string $tier): ?int
    {
        return match ($tier) {
            'free' => 3,
            'pro' => 20,
            default => null,
        };
    }
}
