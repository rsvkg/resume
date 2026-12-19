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

    public function test_homepage_is_agent_ready_with_json_ld_links_headers_and_webmcp(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Organization"', false);
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"WebApplication"', false);
        $response->assertSee('"@type":"WebPage"', false);
        $response->assertSee('"sameAs"', false);
        $response->assertSee('mailto:contact@portfoliohub.astrosvia.com', false);
        $response->assertSee('navigator.modelContext.registerTool', false);
        $response->assertSee('/about', false);
        $response->assertSee('/contact', false);
        $response->assertSee('/terms', false);
        $response->assertHeader('Link');
    }

    public function test_homepage_serves_markdown_when_accept_header_requests_it(): void
    {
        $response = $this->withHeaders(['Accept' => 'text/markdown'])->get('/');
        $response->assertOk();
        $this->assertStringStartsWith('text/markdown', (string) $response->headers->get('Content-Type'));
        $response->assertSee('# PortfolioHub', false);
    }

    public function test_agent_endpoints_llms_mcp_robots_and_legal_pages_return_200(): void
    {
        $this->get('/about')->assertOk()->assertSee('About PortfolioHub');
        $this->get('/contact')->assertOk()->assertSee('contact@portfoliohub.astrosvia.com');
        $this->get('/terms')->assertOk()->assertSee('Terms of Service');
        $this->get('/privacy')->assertOk()->assertSee('Privacy Policy');

        $llms = $this->get('/llms.txt');
        $llms->assertOk();
        $llms->assertSee('# PortfolioHub');

        $card = $this->get('/.well-known/mcp/server-card.json');
        $card->assertOk();
        $card->assertJsonPath('name', 'PortfolioHub');
        $card->assertJsonPath('version', '1.0.0');

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee('Content-Signal: search=yes, ai-train=no');
        $robots->assertSee('Sitemap:');
    }
}
