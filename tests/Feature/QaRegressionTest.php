<?php

namespace Tests\Feature;

use App\Models\CareerPreference;
use App\Models\Portfolio;
use App\Models\Theme;
use App\Models\User;
use Database\Seeders\ThemeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QaRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ThemeSeeder::class);
    }

    public function test_admin_without_portfolio_can_open_dashboard_without_500(): void
    {
        $admin = User::factory()->create([
            'username' => 'adminqa',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->assertNull($admin->portfolio);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $this->assertDatabaseHas('portfolios', ['user_id' => $admin->id]);
    }

    public function test_career_preferences_handles_nullable_radius_and_industry_without_sql_error(): void
    {
        $user = User::factory()->create([
            'username' => 'prefqa',
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post('/dashboard/career/preferences', [
            'country' => 'India',
            'state' => 'Haryana',
            'city' => 'Panchkula',
            'search_radius_km' => '',
            'work_mode' => 'any',
            'experience_level' => 'mid',
            'job_type' => 'full-time',
            'preferred_industry' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $pref = CareerPreference::where('user_id', $user->id)->first();
        $this->assertNotNull($pref);
        $this->assertSame(50, (int) $pref->search_radius_km);
        $this->assertSame('Software & IT', $pref->preferred_industry);
    }

    public function test_homepage_uses_dynamic_featured_username_instead_of_hardcoded_vikash(): void
    {
        $user = User::factory()->create([
            'name' => 'Rsvkg Test',
            'username' => 'rsvkg_custom',
            'role' => 'user',
            'is_active' => true,
        ]);

        Portfolio::create([
            'user_id' => $user->id,
            'full_name' => 'Rsvkg Test',
            'headline' => 'Full Stack Developer',
            'is_published' => true,
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('/rsvkg_custom');
        $response->assertDontSee('>/vikash<', false);
    }

    public function test_all_10_themes_render_successfully_in_preview_mode(): void
    {
        $user = User::factory()->create([
            'username' => 'themeqa',
            'role' => 'user',
            'is_active' => true,
        ]);

        Portfolio::create([
            'user_id' => $user->id,
            'full_name' => 'Theme QA',
            'headline' => 'Engineer',
            'is_published' => false,
        ]);

        $themes = Theme::where('is_active', true)->get();
        $this->assertCount(10, $themes);

        foreach ($themes as $theme) {
            $res = $this->actingAs($user)->get("/themeqa?preview=1&theme={$theme->slug}");
            $res->assertOk();
        }
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create([
            'username' => 'regularqa',
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->post('/admin/plans', ['name' => 'Hack'])->assertForbidden();
    }
}
