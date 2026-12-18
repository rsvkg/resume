<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\Theme;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_and_seeded_public_portfolios_render_correctly(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('PortfolioHub')->assertSee('/vikash');

        // Vikash uses preserved iPortfolio Classic theme
        $vikashResponse = $this->get('/vikash');
        $vikashResponse->assertStatus(200)
            ->assertSee('Vikash Gupta')
            ->assertSee('Laravel Developer')
            ->assertSee('assets/css/style.css')
            ->assertSee('assets/js/main.js')
            ->assertSee('LPS Web Technology')
            ->assertSeeInOrder([
                'Education',
                'Certifications &amp; Awards',
                'Professional Experience',
            ], false);

        // Different users see different portfolios and themes
        $this->get('/rahul')
            ->assertStatus(200)
            ->assertSee('Rahul Sharma')
            ->assertSee('Frontend Architect')
            ->assertDontSee('Vikash Gupta');

        $this->get('/amit')
            ->assertStatus(200)
            ->assertSee('Amit Verma')
            ->assertSee('Cloud &amp; DevOps Architect', false);
    }

    public function test_user_registration_login_and_dashboard_crud(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testdev',
            'email' => 'testdev@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'headline' => 'Backend Engineer',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', ['username' => 'testdev', 'email' => 'testdev@example.com']);
        $this->assertDatabaseHas('portfolios', ['full_name' => 'Test User', 'headline' => 'Backend Engineer']);

        // Update profile
        $this->post('/dashboard/profile', [
            'full_name' => 'Test User Updated',
            'headline' => 'Senior Laravel Engineer',
            'city' => 'Delhi',
            'show_portfolio' => '1',
        ])->assertRedirect('/dashboard?tab=profile');

        $this->assertDatabaseHas('portfolios', ['full_name' => 'Test User Updated', 'city' => 'Delhi']);

        // Add skill & verify on public page
        $this->post('/dashboard/skills', [
            'name' => 'Docker',
            'percentage' => 88,
            'category' => 'DevOps',
        ])->assertRedirect('/dashboard?tab=skills');

        $this->get('/testdev')
            ->assertStatus(200)
            ->assertSee('Test User Updated')
            ->assertSee('Docker');
    }

    public function test_theme_switching_across_all_10_themes(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $this->actingAs($vikash);

        $themes = Theme::where('is_active', true)->get();
        $this->assertCount(10, $themes);

        foreach ($themes as $theme) {
            $this->post('/dashboard/appearance', [
                'selected_theme_id' => $theme->id,
                'primary_color' => '#149ddd',
                'secondary_color' => '#173b6c',
                'font_family' => 'Open Sans',
            ])->assertRedirect('/dashboard?tab=themes');

            $this->get('/vikash')
                ->assertStatus(200)
                ->assertSee('Vikash Gupta');
        }
    }

    public function test_modern_developer_and_executive_editorial_themes(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail(); // Pro plan
        $rahul = User::where('username', 'rahul')->firstOrFail();   // Free plan

        $modernDev = Theme::where('slug', 'modern-developer')->firstOrFail();
        $execEd = Theme::where('slug', 'executive-editorial')->firstOrFail();

        // Free user can apply Modern Developer (Free), blocked from Executive Editorial (Pro)
        $this->actingAs($rahul)->post('/dashboard/appearance', [
            'selected_theme_id' => $modernDev->id,
            'primary_color' => '#a6f36b',
            'secondary_color' => '#0c151b',
            'font_family' => 'DM Sans',
        ])->assertRedirect('/dashboard?tab=themes');

        $this->actingAs($rahul)->post('/dashboard/appearance', [
            'selected_theme_id' => $execEd->id,
            'primary_color' => '#a45f42',
            'secondary_color' => '#252820',
            'font_family' => 'DM Sans',
        ])->assertSessionHasErrors('selected_theme_id');

        // Pro user can apply Executive Editorial and render with complete data
        $this->actingAs($vikash)->post('/dashboard/appearance', [
            'selected_theme_id' => $execEd->id,
            'primary_color' => '#a45f42',
            'secondary_color' => '#252820',
            'font_family' => 'DM Sans',
        ])->assertRedirect('/dashboard?tab=themes');

        $this->get('/vikash')
            ->assertStatus(200)
            ->assertSee('Vikash Gupta')
            ->assertSee('LPS Web Technology')
            ->assertSee('Selected projects');

        // Minimal user with missing optional data renders cleanly without errors
        auth()->logout();
        $this->post('/register', [
            'name' => 'Minimal User',
            'username' => 'minimaluser',
            'email' => 'minimal@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $minUser = User::where('username', 'minimaluser')->firstOrFail();
        $minUser->update(['selected_theme_id' => $modernDev->id]);

        $this->get('/minimaluser')
            ->assertStatus(200)
            ->assertSee('Minimal User')
            ->assertDontSee('Technical toolkit');
    }

    public function test_publish_toggle_and_contact_form(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();

        // Guest can submit contact form
        $this->post('/vikash/contact', [
            'name' => 'Recruiter',
            'email' => 'recruiter@example.com',
            'subject' => 'Job Opportunity',
            'message' => 'We would love to interview you.',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'user_id' => $vikash->id,
            'sender_email' => 'recruiter@example.com',
        ]);

        // Unpublish hides from public but owner preview works
        $this->actingAs($vikash)->post('/dashboard/toggle-publish');
        $this->get('/vikash?preview=1')->assertStatus(200);

        auth()->logout();
        $this->get('/vikash')->assertStatus(404);
    }

    public function test_authorization_and_admin_panel(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $rahul = User::where('username', 'rahul')->firstOrFail();
        $vikashSkill = Skill::where('user_id', $vikash->id)->firstOrFail();

        // Rahul cannot delete Vikash's skill or access /admin
        $this->actingAs($rahul)
            ->delete("/dashboard/skills/{$vikashSkill->id}")
            ->assertStatus(403);

        $this->actingAs($rahul)->get('/admin')->assertStatus(403);

        // Admin can access /admin and toggle user status
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin')->assertStatus(200)->assertSee('Platform Analytics');

        $this->actingAs($admin)->post("/admin/users/{$rahul->id}/toggle")->assertRedirect('/admin?tab=users');
        $this->assertFalse($rahul->fresh()->is_active);
    }

    public function test_dashboard_edit_experience_and_education_with_authorization(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $rahul = User::where('username', 'rahul')->firstOrFail();
        $exp = $vikash->experiences()->firstOrFail();
        $edu = $vikash->educations()->firstOrFail();

        // Owner can update experience and education
        $this->actingAs($vikash)->put("/dashboard/experiences/{$exp->id}", [
            'role' => 'Senior Laravel Developer',
            'company' => $exp->company,
            'start_date' => 'Nov 2022',
            'end_date' => 'Present',
            'is_current' => '1',
        ])->assertRedirect('/dashboard?tab=resume');

        $this->assertDatabaseHas('experiences', [
            'id' => $exp->id,
            'role' => 'Senior Laravel Developer',
            'is_current' => true,
        ]);

        $this->actingAs($vikash)->put("/dashboard/educations/{$edu->id}", [
            'degree' => 'B.Tech CSE (Honours)',
            'institution' => $edu->institution,
            'start_year' => '2017',
            'end_year' => '2021',
        ])->assertRedirect('/dashboard?tab=resume');

        $this->assertDatabaseHas('educations', [
            'id' => $edu->id,
            'degree' => 'B.Tech CSE (Honours)',
        ]);

        // Another user cannot edit Vikash's experience or education
        $this->actingAs($rahul)->put("/dashboard/experiences/{$exp->id}", [
            'role' => 'Hacked',
            'company' => 'Hacked',
        ])->assertStatus(403);
    }
}
