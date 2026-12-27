<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CpanelAndDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_zorvi_x1_demo_landing_page_loads(): void
    {
        $this->get('/zorvi-x1')
            ->assertStatus(200)
            ->assertSee('Zorvi X.1 Vision')
            ->assertSee('NVIDIA TAO Toolkit')
            ->assertSee('NVIDIA TensorRT')
            ->assertSee('NVIDIA Triton Server')
            ->assertSee('NVIDIA DeepStream SDK');
    }

    public function test_cpanel_migrations_page_loads_and_validates_access_key(): void
    {
        $this->get('/cpanel/migrations')
            ->assertStatus(200)
            ->assertSee('Zorviga cPanel Migration Runner');

        config(['services.cpanel.migration_key' => 'secret-test-key']);

        $this->post('/cpanel/migrations', [
            'access_key' => 'wrong-key',
            'action' => 'migrate',
        ])->assertSessionHasErrors('access_key');

        $this->post('/cpanel/migrations', [
            'access_key' => 'secret-test-key',
            'action' => 'migrate',
        ])->assertSessionHas('migration_output');
    }

    public function test_cpanel_migrations_works_even_when_sessions_table_is_missing(): void
    {
        config(['session.driver' => 'database']);
        \Illuminate\Support\Facades\Schema::dropIfExists('sessions');

        $this->get('/cpanel/migrations')
            ->assertStatus(200)
            ->assertSee('Zorviga cPanel Migration Runner');
    }
}
