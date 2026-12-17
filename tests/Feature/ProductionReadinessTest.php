<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Resume;
use App\Models\SubscriptionPlan;
use App\Models\Theme;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_forgot_and_reset_password_flow(): void
    {
        $user = User::where('username', 'vikash')->firstOrFail();

        $this->get('/forgot-password')->assertStatus(200);
        $token = Password::createToken($user);

        $this->get("/reset-password/{$token}?email={$user->email}")->assertStatus(200);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('newpass123', $user->fresh()->password));
    }

    public function test_email_verification_flow(): void
    {
        $this->post('/register', [
            'name' => 'Verify User',
            'username' => 'verifyme',
            'email' => 'verifyme@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/dashboard');

        $user = User::where('username', 'verifyme')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());

        $verifyUrl = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($verifyUrl)->assertRedirect('/dashboard');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_contact_honeypot_and_map_embed_validation(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();

        // Honeypot filled -> silently ignored
        $this->post('/vikash/contact', [
            'website_hp' => 'http://spam.example.com',
            'name' => 'Spam Bot',
            'email' => 'bot@spam.example.com',
            'subject' => 'Buy now',
            'message' => 'Spam message',
        ])->assertSessionHas('contact_success');
        $this->assertDatabaseMissing('contact_messages', ['sender_email' => 'bot@spam.example.com']);

        // Untrusted map URL rejected
        $this->actingAs($vikash)->post('/dashboard/profile', [
            'full_name' => 'Vikash Gupta',
            'map_embed_url' => 'https://evil.example.com/phish',
        ])->assertSessionHasErrors('map_embed_url');

        // Trusted Google Maps embed URL accepted
        $this->actingAs($vikash)->post('/dashboard/profile', [
            'full_name' => 'Vikash Gupta',
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=123',
        ])->assertRedirect('/dashboard?tab=profile');
    }

    public function test_subscription_plan_enforcement(): void
    {
        $rahul = User::where('username', 'rahul')->firstOrFail(); // Free plan
        $freePlan = SubscriptionPlan::where('slug', 'free')->firstOrFail();
        $premiumTheme = Theme::where('is_premium', true)->firstOrFail();

        $this->actingAs($rahul);

        // Premium theme blocked on Free plan
        $this->post('/dashboard/appearance', [
            'selected_theme_id' => $premiumTheme->id,
            'primary_color' => '#149ddd',
            'secondary_color' => '#173b6c',
            'font_family' => 'Open Sans',
        ])->assertSessionHasErrors('selected_theme_id');

        // Custom domain blocked on Free plan
        $this->post('/dashboard/profile', [
            'full_name' => 'Rahul Sharma',
            'custom_domain' => 'rahul.dev',
        ])->assertSessionHasErrors('custom_domain');

        // Fill up max_projects on Free plan
        while ($rahul->projects()->count() < $freePlan->max_projects) {
            $rahul->projects()->create(['title' => 'Extra', 'category' => 'web']);
        }
        $this->post('/dashboard/projects', [
            'title' => 'Over Limit Project',
            'category' => 'web',
        ])->assertSessionHasErrors('plan');
    }

    public function test_qr_seo_analytics_and_contact_management(): void
    {
        $vikash = User::where('username', 'vikash')->firstOrFail();

        // QR PNG
        $qr = $this->get('/vikash/qr');
        $qr->assertStatus(200);
        $this->assertStringContainsString('image/png', (string) $qr->headers->get('content-type'));
        $this->assertStringStartsWith("\x89PNG", $qr->getContent());

        // Sitemap & Robots
        $this->get('/sitemap.xml')->assertStatus(200)->assertSee('/vikash');
        $this->get('/robots.txt')->assertStatus(200)->assertSee('Sitemap:');

        // Public visit logs privacy-conscious view (no IP) & download increments counter
        $this->get('/vikash', ['Referer' => 'https://github.com/rsvkg'])->assertStatus(200);
        $this->assertDatabaseHas('portfolio_views', [
            'user_id' => $vikash->id,
            'ip_address' => null,
            'referrer' => 'github.com',
        ]);

        $this->get('/vikash/resume')->assertStatus(200);
        $this->assertGreaterThan(0, $vikash->portfolio->fresh()->resume_downloads_count);

        // Contact status & notes
        $msg = ContactMessage::create([
            'user_id' => $vikash->id,
            'sender_name' => 'HR Lead',
            'sender_email' => 'hr@company.com',
            'subject' => 'Interview',
            'message' => 'Let us talk',
        ]);

        $this->actingAs($vikash)->put("/dashboard/messages/{$msg->id}", [
            'status' => 'replied',
            'notes' => 'Scheduled call for Friday',
        ])->assertRedirect('/dashboard?tab=messages');

        $this->assertDatabaseHas('contact_messages', [
            'id' => $msg->id,
            'status' => 'replied',
            'notes' => 'Scheduled call for Friday',
            'is_read' => true,
        ]);
    }

    public function test_multiple_resumes_version_history_and_image_optimization(): void
    {
        Storage::fake('public');
        $vikash = User::where('username', 'vikash')->firstOrFail();
        $this->actingAs($vikash);

        // Create second resume profile
        $this->post('/dashboard/resume/profiles', ['title' => 'Backend Architect CV'])
            ->assertRedirect();

        $second = $vikash->resumes()->where('title', 'Backend Architect CV')->firstOrFail();
        $this->assertFalse($second->is_default);

        // Save snapshot, change template, then restore
        $this->post("/dashboard/resume/{$second->id}/versions", ['version_label' => 'V1 Classic']);
        $version = $second->versions()->firstOrFail();

        $this->post('/dashboard/resume/settings', [
            'resume_id' => $second->id,
            'title' => 'Backend Architect CV',
            'template' => 'executive',
            'font_family' => 'Helvetica',
            'font_size' => 12,
            'primary_color' => '#000000',
            'public_resume_source' => 'generated',
        ]);
        $this->assertEquals('executive', $second->fresh()->template);

        $this->post("/dashboard/resume/versions/{$version->id}/restore");
        $this->assertEquals('classic', $second->fresh()->template);

        // Image optimization on profile upload
        $img = UploadedFile::fake()->image('avatar.jpg', 2000, 1500);
        $this->post('/dashboard/profile', [
            'full_name' => 'Vikash Gupta',
            'profile_image' => $img,
        ])->assertRedirect('/dashboard?tab=profile');

        $storedPath = $vikash->portfolio->fresh()->profile_image;
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_admin_user_search_and_filter(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)
            ->get('/admin?tab=users&q=vikash&status=active')
            ->assertStatus(200)
            ->assertSee('Vikash Gupta')
            ->assertDontSee('Rahul Sharma');
    }
}
