<?php

namespace Tests\Feature;

use App\Models\SchoolYear;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnsureRegistrationOpenMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_register_returns_forbidden_when_registration_window_closed(): void
    {
        $this->seed();

        SchoolYear::query()->where('is_active', true)->update([
            'registration_end' => now()->subDay(),
        ]);

        $response = $this->post(route('register.store'), []);

        $response->assertForbidden();
    }

    public function test_post_register_passes_middleware_when_window_open(): void
    {
        $this->seed();

        // Missing fields → validation error, but middleware must allow the request through.
        $response = $this->post(route('register.store'), []);

        $response->assertSessionHasErrors();
        $response->assertStatus(302);
    }
}
