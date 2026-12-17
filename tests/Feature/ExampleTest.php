<?php

namespace Tests\Feature;

use App\Models\Pme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_access_homepage(): void
    {
        Pme::factory()->create();

        $response = $this->get('/');

        $response->assertOk();
    }

    public function test_authenticated_user_is_redirected_from_homepage(): void
    {
        $user = User::factory()->create([
            'role' => 'client',
            'status' => 'active',
        ]);

        $this->actingAs($user);

        $response = $this->get('/');

        $response->assertRedirect(route('dashboard.client'));
    }
}
