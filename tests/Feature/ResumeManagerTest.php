<?php

namespace Tests\Feature;

use App\Models\Resume;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResumeManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_upload_replace_preview_download_and_delete_resume(): void
    {
        Storage::fake('local');
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $this->actingAs($vikash);

        // 1. Upload PDF
        $pdf = UploadedFile::fake()->create('vikash-cv.pdf', 120, 'application/pdf');
        $this->post('/dashboard/resume/upload', ['resume_file' => $pdf])
            ->assertRedirect('/dashboard?tab=resume-manager&resume_id=1');

        $resume = $vikash->fresh()->resume;
        $this->assertNotNull($resume->uploaded_file_path);
        $this->assertEquals('vikash-cv.pdf', $resume->uploaded_file_name);
        $this->assertEquals('pdf', $resume->uploaded_file_type);
        Storage::disk('local')->assertExists($resume->uploaded_file_path);

        // Preview & download uploaded PDF
        $this->get('/dashboard/resume/uploaded/preview')->assertStatus(200);
        $this->get('/dashboard/resume/uploaded/download')->assertStatus(200);

        $oldPath = $resume->uploaded_file_path;

        // 2. Replace with DOCX (old PDF must be deleted)
        $docx = UploadedFile::fake()->create('vikash-cv.docx', 90, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        $this->post('/dashboard/resume/upload', ['resume_file' => $docx])
            ->assertRedirect('/dashboard?tab=resume-manager&resume_id=1');

        $resume->refresh();
        $this->assertEquals('docx', $resume->uploaded_file_type);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($resume->uploaded_file_path);

        // 3. Delete uploaded resume
        $newPath = $resume->uploaded_file_path;
        $this->delete('/dashboard/resume/uploaded')->assertRedirect('/dashboard?tab=resume-manager&resume_id=1');
        Storage::disk('local')->assertMissing($newPath);
        $this->assertNull($resume->fresh()->uploaded_file_path);
    }

    public function test_rejects_invalid_resume_file_type(): void
    {
        Storage::fake('local');
        $vikash = User::where('username', 'vikash')->firstOrFail();

        $bad = UploadedFile::fake()->create('script.php', 10, 'text/x-php');
        $this->actingAs($vikash)
            ->post('/dashboard/resume/upload', ['resume_file' => $bad])
            ->assertSessionHasErrors('resume_file');
    }

    public function test_customize_preview_and_download_pdf_and_docx(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $this->actingAs($vikash);

        $this->get('/dashboard?tab=resume-manager')
            ->assertStatus(200)
            ->assertSee('Resume Manager');

        $this->post('/dashboard/resume/settings', [
            'template' => 'modern',
            'font_family' => 'DejaVu Sans',
            'font_size' => 11,
            'primary_color' => '#0f766e',
            'public_resume_source' => 'generated',
            'languages' => 'English, Hindi',
            'custom_summary' => 'Senior Laravel & Cloud Architect.',
            'visible_sections' => ['summary', 'experience', 'education', 'skills', 'languages'],
            'section_order_input' => 'summary,skills,experience,education,languages',
            'show_photo' => '1',
            'show_download_button' => '1',
        ])->assertRedirect('/dashboard?tab=resume-manager&resume_id=1');

        // Preview all 4 templates
        foreach (array_keys(Resume::TEMPLATES) as $tpl) {
            $this->get("/dashboard/resume/preview?template={$tpl}")
                ->assertStatus(200)
                ->assertSee('Vikash Gupta')
                ->assertSee('Senior Laravel');
        }

        // Download generated PDF
        $pdfRes = $this->get('/dashboard/resume/download/pdf');
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', $pdfRes->getContent());

        // Download generated DOCX
        $docxRes = $this->get('/dashboard/resume/download/docx');
        $docxRes->assertStatus(200);
        $this->assertStringContainsString('vikash-resume.docx', (string) $docxRes->headers->get('content-disposition'));
    }

    public function test_public_portfolio_resume_download_and_authorization(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $rahul = User::where('username', 'rahul')->firstOrFail();

        // Guest can download Vikash's generated PDF when enabled
        $res = $this->get('/vikash/resume');
        $res->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $res->getContent());

        // Disable public download button
        $this->actingAs($vikash)->post('/dashboard/resume/settings', [
            'template' => 'classic',
            'font_family' => 'DejaVu Sans',
            'font_size' => 11,
            'primary_color' => '#149ddd',
            'public_resume_source' => 'generated',
            'show_download_button' => '0',
        ]);

        // Another user or guest gets 403 on public download
        $this->actingAs($rahul)->get('/vikash/resume')->assertStatus(403);

        // Guest cannot access dashboard resume endpoints
        auth()->logout();
        $this->get('/dashboard/resume/download/pdf')->assertRedirect('/login');
    }
}
