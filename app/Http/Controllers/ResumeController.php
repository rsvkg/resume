<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\ResumeVersion;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeController extends Controller
{
    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'resume_file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'resume_id' => ['nullable', 'integer'],
        ]);

        $user = Auth::user();
        $resume = Resume::forUser($user, $request->integer('resume_id') ?: null);
        $file = $request->file('resume_file');

        if ($resume->uploaded_file_path && Storage::disk('local')->exists($resume->uploaded_file_path)) {
            Storage::disk('local')->delete($resume->uploaded_file_path);
        }

        $path = $file->store("resumes/{$user->id}", 'local');

        $resume->update([
            'uploaded_file_path' => $path,
            'uploaded_file_name' => $file->getClientOriginalName(),
            'uploaded_file_type' => strtolower($file->getClientOriginalExtension()),
            'uploaded_file_size' => $file->getSize(),
        ]);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', 'Resume uploaded successfully.');
    }

    public function previewUploaded(Request $request): BinaryFileResponse
    {
        $resume = Resume::forUser(Auth::user(), $request->integer('resume_id') ?: null);
        abort_if(!$resume->uploaded_file_path || !Storage::disk('local')->exists($resume->uploaded_file_path), 404);
        abort_if($resume->uploaded_file_type !== 'pdf', 400, 'Inline preview is available for PDF files.');

        return response()->file(Storage::disk('local')->path($resume->uploaded_file_path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $resume->uploaded_file_name . '"',
        ]);
    }

    public function downloadUploaded(Request $request): StreamedResponse
    {
        $resume = Resume::forUser(Auth::user(), $request->integer('resume_id') ?: null);
        abort_if(!$resume->uploaded_file_path || !Storage::disk('local')->exists($resume->uploaded_file_path), 404);

        return Storage::disk('local')->download($resume->uploaded_file_path, $resume->uploaded_file_name);
    }

    public function deleteUploaded(Request $request): RedirectResponse
    {
        $resume = Resume::forUser(Auth::user(), $request->integer('resume_id') ?: null);
        if ($resume->uploaded_file_path && Storage::disk('local')->exists($resume->uploaded_file_path)) {
            Storage::disk('local')->delete($resume->uploaded_file_path);
        }

        $resume->update([
            'uploaded_file_path' => null,
            'uploaded_file_name' => null,
            'uploaded_file_type' => null,
            'uploaded_file_size' => null,
            'public_resume_source' => 'generated',
        ]);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', 'Uploaded resume deleted.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $resume = Resume::forUser($user, $request->integer('resume_id') ?: null);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'template' => ['required', Rule::in(array_keys(Resume::TEMPLATES))],
            'font_family' => ['required', 'string', 'max:60'],
            'font_size' => ['required', 'integer', 'min:9', 'max:14'],
            'primary_color' => ['required', 'string', 'max:20'],
            'public_resume_source' => ['required', Rule::in(['generated', 'uploaded'])],
            'custom_summary' => ['nullable', 'string', 'max:2500'],
            'languages' => ['nullable', 'string', 'max:255'],
            'visible_sections' => ['nullable', 'array'],
            'visible_sections.*' => [Rule::in(Resume::DEFAULT_SECTIONS)],
            'section_order_input' => ['nullable', 'string', 'max:255'],
        ]);

        $order = Resume::DEFAULT_SECTIONS;
        if (!empty($validated['section_order_input'])) {
            $parsed = array_values(array_filter(array_map('trim', explode(',', $validated['section_order_input']))));
            $validParsed = array_values(array_intersect($parsed, Resume::DEFAULT_SECTIONS));
            foreach (Resume::DEFAULT_SECTIONS as $sec) {
                if (!in_array($sec, $validParsed, true)) {
                    $validParsed[] = $sec;
                }
            }
            $order = $validParsed;
        }

        // Save snapshot before updating if this resume already had settings saved
        if ($resume->last_generated_at) {
            $resume->saveSnapshot();
        }

        $resume->update([
            'title' => ($validated['title'] ?? null) ?: $resume->title,
            'template' => $validated['template'],
            'font_family' => $validated['font_family'],
            'font_size' => $validated['font_size'],
            'primary_color' => $validated['primary_color'],
            'show_photo' => $request->boolean('show_photo'),
            'show_download_button' => $request->boolean('show_download_button'),
            'public_resume_source' => $validated['public_resume_source'],
            'custom_summary' => $validated['custom_summary'] ?? null,
            'languages' => $validated['languages'] ?? null,
            'visible_sections' => $validated['visible_sections'] ?? [],
            'section_order' => $order,
            'last_generated_at' => now(),
        ]);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', 'Resume settings saved and version snapshot created.');
    }

    public function createProfile(Request $request): RedirectResponse
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:120']]);
        $user = Auth::user();

        $resume = $user->resumes()->create([
            'title' => $data['title'],
            'is_default' => false,
            'template' => 'classic',
            'font_family' => 'DejaVu Sans',
            'font_size' => 11,
            'primary_color' => $user->portfolio?->primary_color ?: '#149ddd',
            'show_photo' => true,
            'show_download_button' => true,
            'public_resume_source' => 'generated',
            'languages' => 'English, Hindi',
            'visible_sections' => Resume::DEFAULT_SECTIONS,
            'section_order' => Resume::DEFAULT_SECTIONS,
        ]);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', 'New resume profile created.');
    }

    public function setDefaultProfile(Resume $resume): RedirectResponse
    {
        abort_if($resume->user_id !== Auth::id(), 403);
        Auth::user()->resumes()->update(['is_default' => false]);
        $resume->update(['is_default' => true]);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', "{$resume->title} is now your default public resume.");
    }

    public function deleteProfile(Resume $resume): RedirectResponse
    {
        abort_if($resume->user_id !== Auth::id(), 403);
        abort_if($resume->is_default, 400, 'Cannot delete your default resume profile.');
        if ($resume->uploaded_file_path && Storage::disk('local')->exists($resume->uploaded_file_path)) {
            Storage::disk('local')->delete($resume->uploaded_file_path);
        }
        $resume->delete();

        return redirect()->route('dashboard', ['tab' => 'resume-manager'])->with('success', 'Resume profile deleted.');
    }

    public function saveVersion(Request $request, Resume $resume): RedirectResponse
    {
        abort_if($resume->user_id !== Auth::id(), 403);
        $data = $request->validate(['version_label' => ['nullable', 'string', 'max:120']]);
        $resume->saveSnapshot($data['version_label'] ?? null);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', 'Version snapshot saved.');
    }

    public function restoreVersion(ResumeVersion $version): RedirectResponse
    {
        abort_if($version->user_id !== Auth::id(), 403);
        $resume = $version->resume;
        $snap = $version->snapshot ?? [];
        $resume->update([
            'title' => $snap['title'] ?? $resume->title,
            'template' => $snap['template'] ?? $resume->template,
            'font_family' => $snap['font_family'] ?? $resume->font_family,
            'font_size' => $snap['font_size'] ?? $resume->font_size,
            'primary_color' => $snap['primary_color'] ?? $resume->primary_color,
            'show_photo' => $snap['show_photo'] ?? $resume->show_photo,
            'show_download_button' => $snap['show_download_button'] ?? $resume->show_download_button,
            'public_resume_source' => $snap['public_resume_source'] ?? $resume->public_resume_source,
            'custom_summary' => $snap['custom_summary'] ?? $resume->custom_summary,
            'languages' => $snap['languages'] ?? $resume->languages,
            'visible_sections' => $snap['visible_sections'] ?? $resume->visible_sections,
            'section_order' => $snap['section_order'] ?? $resume->section_order,
        ]);

        return redirect()->route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $resume->id])->with('success', "Restored '{$version->version_label}'.");
    }

    public function previewGenerated(Request $request): View
    {
        $user = $this->loadResumeUser(Auth::user());
        $resume = Resume::forUser($user, $request->integer('resume_id') ?: null);

        if ($request->filled('template') && array_key_exists($request->string('template')->toString(), Resume::TEMPLATES)) {
            $resume->template = $request->string('template')->toString();
        }

        return view($this->templateView($resume->template), $this->viewData($user, $resume, true));
    }

    public function downloadPdf(Request $request): Response
    {
        $user = $this->loadResumeUser(Auth::user());
        $resume = Resume::forUser($user, $request->integer('resume_id') ?: null);
        $resume->update(['last_generated_at' => now()]);

        return self::buildPdf($user, $resume)->download($user->username . '-resume.pdf');
    }

    public static function buildPdf(User $user, Resume $resume): \Barryvdh\DomPDF\PDF
    {
        $controller = new self();
        $user = $controller->loadResumeUser($user);

        return Pdf::loadView(
            $controller->templateView($resume->template),
            $controller->viewData($user, $resume, false)
        )->setPaper('a4', 'portrait');
    }

    public function downloadDocx(Request $request): BinaryFileResponse
    {
        $user = $this->loadResumeUser(Auth::user());
        $resume = Resume::forUser($user, $request->integer('resume_id') ?: null);
        $resume->update(['last_generated_at' => now()]);

        $portfolio = $user->portfolio;
        $accentHex = ltrim($resume->primary_color ?: '#149ddd', '#');
        $fontName = $resume->font_family === 'DejaVu Sans' ? 'Calibri' : ($resume->font_family ?: 'Calibri');
        $baseSize = (int) ($resume->font_size ?: 11);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName($fontName);
        $phpWord->setDefaultFontSize($baseSize);

        $section = $phpWord->addSection([
            'marginTop' => 720,
            'marginBottom' => 720,
            'marginLeft' => 840,
            'marginRight' => 840,
        ]);

        // Header
        $section->addText($portfolio?->full_name ?? $user->name, ['bold' => true, 'size' => $baseSize + 9, 'color' => $accentHex], ['spaceAfter' => 60]);
        if ($portfolio?->headline) {
            $section->addText($portfolio->headline, ['bold' => true, 'size' => $baseSize + 2, 'color' => '334155'], ['spaceAfter' => 80]);
        }

        $contactParts = array_filter([
            $portfolio?->email,
            $portfolio?->phone,
            $portfolio?->city,
            $portfolio?->website,
        ]);
        if ($contactParts) {
            $section->addText(implode('  |  ', $contactParts), ['size' => $baseSize - 1, 'color' => '475569'], ['spaceAfter' => 180]);
        }

        $addHeading = function (string $title) use ($section, $accentHex, $baseSize): void {
            $section->addText(strtoupper($title), ['bold' => true, 'size' => $baseSize + 1, 'color' => $accentHex], [
                'spaceBefore' => 160,
                'spaceAfter' => 80,
                'borderBottomSize' => 6,
                'borderBottomColor' => $accentHex,
            ]);
        };

        foreach ($resume->orderedVisibleSections() as $sec) {
            if ($sec === 'summary') {
                $summary = $resume->custom_summary ?: ($portfolio?->resume_summary ?: $portfolio?->short_bio);
                if ($summary) {
                    $addHeading('Professional Summary');
                    $section->addText($summary, ['size' => $baseSize], ['spaceAfter' => 100]);
                }
            } elseif ($sec === 'experience' && $user->experiences->isNotEmpty()) {
                $addHeading('Work Experience');
                foreach ($user->experiences as $exp) {
                    $dates = trim(($exp->start_date ?? '') . ' - ' . ($exp->is_current ? 'Present' : ($exp->end_date ?? '')), ' -');
                    $section->addText("{$exp->role} — {$exp->company}" . ($dates ? " ({$dates})" : ''), ['bold' => true, 'size' => $baseSize], ['spaceAfter' => 40]);
                    if ($exp->location) {
                        $section->addText($exp->location, ['italic' => true, 'size' => $baseSize - 1, 'color' => '64748b'], ['spaceAfter' => 40]);
                    }
                    foreach ($exp->descriptionLines() as $line) {
                        $section->addListItem($line, 0, ['size' => $baseSize - 0.5]);
                    }
                    if ($exp->skills_used) {
                        $section->addText('Skills: ' . $exp->skills_used, ['italic' => true, 'size' => $baseSize - 1, 'color' => '475569'], ['spaceAfter' => 100]);
                    }
                }
            } elseif ($sec === 'education' && $user->educations->isNotEmpty()) {
                $addHeading('Education');
                foreach ($user->educations as $edu) {
                    $years = trim(($edu->start_year ?? '') . ' - ' . ($edu->end_year ?? ''), ' -');
                    $section->addText($edu->degree . ($years ? " ({$years})" : ''), ['bold' => true, 'size' => $baseSize], ['spaceAfter' => 30]);
                    $section->addText($edu->institution . ($edu->grade ? " | Grade: {$edu->grade}" : ''), ['italic' => true, 'size' => $baseSize - 1, 'color' => '475569'], ['spaceAfter' => 40]);
                    if ($edu->description) {
                        $section->addText($edu->description, ['size' => $baseSize - 0.5], ['spaceAfter' => 90]);
                    }
                }
            } elseif ($sec === 'skills' && $user->skills->isNotEmpty()) {
                $addHeading('Skills');
                $skillText = $user->skills->map(fn ($s) => "{$s->name} ({$s->percentage}%)")->implode('  •  ');
                $section->addText($skillText, ['size' => $baseSize], ['spaceAfter' => 100]);
            } elseif ($sec === 'projects' && $user->projects->isNotEmpty()) {
                $addHeading('Projects');
                foreach ($user->projects as $project) {
                    $section->addText($project->title . ($project->technologies ? " [{$project->technologies}]" : ''), ['bold' => true, 'size' => $baseSize], ['spaceAfter' => 30]);
                    if ($project->short_description) {
                        $section->addText($project->short_description, ['size' => $baseSize - 0.5], ['spaceAfter' => 80]);
                    }
                }
            } elseif ($sec === 'certifications' && $user->certifications->isNotEmpty()) {
                $addHeading('Certifications');
                foreach ($user->certifications as $cert) {
                    $section->addListItem("{$cert->title} — {$cert->issuer}" . ($cert->issue_date ? " ({$cert->issue_date})" : ''), 0, ['size' => $baseSize - 0.5]);
                }
            } elseif ($sec === 'awards' && $user->awards->isNotEmpty()) {
                $addHeading('Awards');
                foreach ($user->awards as $award) {
                    $section->addListItem("{$award->title}" . ($award->issuer ? " — {$award->issuer}" : '') . ($award->award_date ? " ({$award->award_date})" : ''), 0, ['size' => $baseSize - 0.5]);
                }
            } elseif ($sec === 'languages' && $resume->languages) {
                $addHeading('Languages');
                $section->addText($resume->languages, ['size' => $baseSize], ['spaceAfter' => 100]);
            }
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'resume_docx_');
        $docxPath = $tmpFile . '.docx';
        @unlink($tmpFile);

        IOFactory::createWriter($phpWord, 'Word2007')->save($docxPath);

        return response()->download($docxPath, $user->username . '-resume.docx')->deleteFileAfterSend(true);
    }

    private function loadResumeUser(User $user): User
    {
        return $user->load([
            'portfolio',
            'skills',
            'experiences',
            'educations',
            'projects',
            'certifications',
            'awards',
            'socialLinks',
        ]);
    }

    private function templateView(string $template): string
    {
        return match ($template) {
            'modern' => 'resumes.templates.modern',
            'executive' => 'resumes.templates.executive',
            'minimal' => 'resumes.templates.minimal',
            default => 'resumes.templates.classic',
        };
    }

    private function viewData(User $user, Resume $resume, bool $isPreview): array
    {
        $portfolio = $user->portfolio;
        $photoDataUri = null;

        if ($resume->show_photo && $portfolio) {
            if ($isPreview) {
                $photoDataUri = $portfolio->profileImageUrl();
            } else {
                $path = $portfolio->profile_image;
                $fullPath = null;
                if ($path && str_starts_with($path, 'assets/')) {
                    $fullPath = public_path($path);
                } elseif ($path && Storage::disk('public')->exists($path)) {
                    $fullPath = Storage::disk('public')->path($path);
                } else {
                    $fullPath = public_path('assets/img/IMG_20220825_202454_1.jpg');
                }

                if ($fullPath && is_file($fullPath) && filesize($fullPath) <= 1048576) {
                    $photoDataUri = $fullPath;
                }
            }
        }

        return [
            'user' => $user,
            'portfolio' => $portfolio,
            'resume' => $resume,
            'sections' => $resume->orderedVisibleSections(),
            'summaryText' => $resume->custom_summary ?: ($portfolio?->resume_summary ?: $portfolio?->short_bio),
            'photoDataUri' => $photoDataUri,
            'isPreview' => $isPreview,
        ];
    }
}
