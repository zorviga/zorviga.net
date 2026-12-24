<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_loads_with_ba_report_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Centralized Visual Inspection');
        $response->assertSee('NVIDIA Metropolis');
        $response->assertSee('NVIDIA DeepStream');
        $response->assertSee('NVIDIA TAO Toolkit');
        $response->assertSee('NVIDIA TensorRT');
        $response->assertSee('NVIDIA Triton');
        $response->assertSee('NVIDIA Jetson');
        $response->assertSee('Zorviga Technologies (Pvt) Ltd');
        $response->assertSee('Zorviga Technologies Inc.');
        $response->assertSee('+94 25 555 0428');
        $response->assertSee('+1 202-555-0186');
    }

    public function test_dashboard_redirects_unauthenticated_users_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_contact_inquiry_persists_to_database_and_validates_turnstile_when_configured(): void
    {
        config(['services.turnstile.secret_key' => 'test-secret']);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $response = $this->post('/contact', [
            'name' => 'Kishore Vithurshan',
            'email' => 'kishore@zorviga.net',
            'company' => 'Zorviga Technologies',
            'facility_count' => '2 plants',
            'message' => 'Interested in a platform walkthrough.',
            'cf-turnstile-response' => 'valid-token',
        ]);

        $response->assertRedirect(route('home') . '#contact');
        $response->assertSessionHas('inquiry_success');

        $this->assertDatabaseHas('contact_inquiries', [
            'email' => 'kishore@zorviga.net',
            'company' => 'Zorviga Technologies',
        ]);
    }

    public function test_contact_inquiry_rejects_invalid_turnstile_token_when_configured(): void
    {
        config(['services.turnstile.secret_key' => 'test-secret']);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
        ]);

        $response = $this->post('/contact', [
            'name' => 'Bot User',
            'email' => 'bot@example.com',
            'message' => 'Spam',
            'cf-turnstile-response' => 'bad-token',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
    }
}
