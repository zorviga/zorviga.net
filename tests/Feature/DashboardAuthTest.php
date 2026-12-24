<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_renders(): void
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('Sign in to Zorviga');
    }

    public function test_user_can_login_and_access_all_dashboard_modules(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@zorviga.net',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $this->get('/dashboard')->assertStatus(200)->assertSee('Quality Overview');
        $this->get('/dashboard/projects')->assertStatus(200)->assertSee('Inspection Projects');
        $this->get('/dashboard/inspections')->assertStatus(200)->assertSee('Inspection Records');
        $this->get('/dashboard/evidence')->assertStatus(200)->assertSee('Image Evidence Repository');
        $this->get('/dashboard/defects')->assertStatus(200)->assertSee('Defect Classification');
        $this->get('/dashboard/corrective-actions')->assertStatus(200)->assertSee('Corrective Action Tracker');
        $this->get('/dashboard/audit-logs')->assertStatus(200)->assertSee('Audit Trail');
        $this->get('/dashboard/reports/export')->assertStatus(200)->assertHeader('content-type', 'text/csv; charset=utf-8');
    }

    public function test_authenticated_user_can_create_project_and_log_inspection(): void
    {
        $user = User::where('email', 'manager@zorviga.net')->firstOrFail();

        $this->actingAs($user)
            ->post('/dashboard/projects', [
                'name' => 'Line Z Optical Verification',
                'facility_id' => 1,
                'product_id' => 1,
                'production_line' => 'Line Z-01',
                'batch_number' => 'BTH-2026-999',
                'criteria' => 'Zero surface anomalies.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inspection_projects', [
            'name' => 'Line Z Optical Verification',
            'batch_number' => 'BTH-2026-999',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'PROJECT_CREATED',
        ]);
    }
}
