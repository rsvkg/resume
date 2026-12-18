<?php

namespace Tests\Feature;

use App\Models\CareerAnalysis;
use App\Models\SavedJob;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\Career\CvTextExtractor;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Tests\TestCase;

class CareerIntelligenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_docx_text_extraction_works(): void
    {
        $phpWord = new PhpWord();
        $sec = $phpWord->addSection();
        $sec->addText('Vikash Gupta Laravel PHP MySQL Developer');
        $tmp = tempnam(sys_get_temp_dir(), 'cv_') . '.docx';
        IOFactory::createWriter($phpWord, 'Word2007')->save($tmp);

        $text = (new CvTextExtractor())->extractFromFile($tmp, 'docx');
        @unlink($tmp);

        $this->assertStringContainsString('Laravel PHP MySQL', $text);
    }

    public function test_cv_analysis_ats_recommendations_and_user_isolation(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $rahul = User::where('username', 'rahul')->firstOrFail();

        $this->actingAs($vikash);

        // Run CV analysis from PortfolioHub profile
        $this->post('/dashboard/career/analyze', [
            'source_type' => 'profile',
            'target_role' => 'Backend Engineer',
        ])->assertRedirect('/dashboard/career?sub=ats');

        $analysis = CareerAnalysis::where('user_id', $vikash->id)->firstOrFail();
        $this->assertGreaterThan(0, $analysis->ats_score);
        $this->assertCount(10, $analysis->category_scores);
        $this->assertNotEmpty($vikash->careerRecommendations()->get());

        // Edit extracted result
        $result = $analysis->result;
        $this->put("/dashboard/career/results/{$result->id}", [
            'extracted_name' => 'Vikash K. Gupta',
            'total_experience_years' => 3.5,
            'technical_skills_csv' => 'PHP, Laravel, MySQL, Docker',
        ])->assertRedirect('/dashboard/career?sub=analyzer');

        $this->assertEquals('Vikash K. Gupta', $result->fresh()->extracted_name);

        // User isolation: Rahul cannot edit or delete Vikash's analysis
        $this->actingAs($rahul)->put("/dashboard/career/results/{$result->id}", [
            'extracted_name' => 'Hacked',
        ])->assertStatus(403);

        $this->actingAs($rahul)->delete("/dashboard/career/analyses/{$analysis->id}")->assertStatus(403);
    }

    public function test_location_preferences_live_job_api_fallback_and_saved_jobs(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $this->actingAs($vikash);

        $this->post('/dashboard/career/preferences', [
            'country' => 'India',
            'state' => 'Haryana',
            'city' => 'Panchkula',
            'work_mode' => 'remote',
            'experience_level' => 'mid',
            'job_type' => 'full-time',
            'target_role' => 'Laravel Developer',
        ])->assertRedirect();

        $this->assertDatabaseHas('career_preferences', [
            'user_id' => $vikash->id,
            'city' => 'Panchkula',
        ]);

        // Simulate external job API failure -> graceful fallback (no fake jobs created)
        Http::fake(['*' => Http::response([], 503)]);
        $this->post('/dashboard/career/jobs/search', [
            'city' => 'Chandigarh',
            'work_mode' => 'remote',
            'target_role' => 'Laravel Developer',
        ])->assertRedirect('/dashboard/career?sub=jobs');

        $this->assertCount(0, $vikash->jobRecommendations()->get());

        // Save job & update status
        $this->post('/dashboard/career/jobs/save', [
            'title' => 'Senior Laravel Engineer',
            'company' => 'Acme Tech',
            'location' => 'Bengaluru',
        ])->assertRedirect('/dashboard/career?sub=saved');

        $saved = SavedJob::where('user_id', $vikash->id)->firstOrFail();
        $this->put("/dashboard/career/saved/{$saved->id}", [
            'status' => 'applied',
            'notes' => 'Applied via portal',
        ])->assertRedirect('/dashboard/career?sub=saved');

        $this->assertEquals('applied', $saved->fresh()->status);
    }

    public function test_subscription_plan_enforcement_and_premium_features(): void
    {
        $rahul = User::where('username', 'rahul')->firstOrFail(); // Free plan
        $enterprise = SubscriptionPlan::where('slug', 'enterprise')->firstOrFail();

        // Free user blocked from Skill Gap, AI Assistant, and PDF Report
        $this->actingAs($rahul)->post('/dashboard/career/skill-gap', ['target_role' => 'Backend Engineer'])
            ->assertSessionHasErrors('plan');
        $this->actingAs($rahul)->post('/dashboard/career/assistant', ['question' => 'Which skills should I learn?'])
            ->assertSessionHasErrors('plan');
        $this->actingAs($rahul)->get('/dashboard/career/report/pdf')
            ->assertSessionHasErrors('plan');

        // Upgrade Rahul to Enterprise (Premium)
        $rahul->update(['plan_id' => $enterprise->id]);

        $this->actingAs($rahul)->post('/dashboard/career/skill-gap', ['target_role' => 'Backend Engineer'])
            ->assertRedirect('/dashboard/career?sub=gaps');
        $this->assertCount(4, $rahul->learningRoadmaps()->get()); // 30, 60, 90, 180 days

        $this->actingAs($rahul)->post('/dashboard/career/assistant', ['question' => 'Which cities have more opportunities?'])
            ->assertRedirect('/dashboard/career?sub=assistant');
        $this->assertCount(1, $rahul->careerAssistantMessages()->get());

        $pdf = $this->actingAs($rahul)->get('/dashboard/career/report/pdf');
        $pdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdf->getContent());
    }
}
