<?php

namespace Tests\Feature;

use App\Models\Pme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PmeProfileVisitsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pme_dashboard_displays_recent_visitors_and_total_views(): void
    {
        $pmeUser = User::create([
            'name' => 'Entreprise Test',
            'email' => 'pme@example.com',
            'phone' => '775001122',
            'password' => 'password123',
            'role' => 'pme',
            'status' => 'active',
        ]);

        $pme = Pme::create([
            'user_id' => $pmeUser->id,
            'company_name' => 'Entreprise Test',
            'sector' => 'Électricité',
            'region' => 'Dakar',
            'whatsapp' => '775001122',
            'website' => 'https://example.com',
        ]);

        $client = User::create([
            'name' => 'Client Visiteur',
            'email' => 'client@example.com',
            'phone' => '776001122',
            'password' => 'password123',
            'role' => 'client',
            'status' => 'active',
        ]);

        $this->actingAs($client)->get(route('pme.show', $pme));

        $response = $this->actingAs($pmeUser)->get(route('dashboard.pme'));

        $response->assertStatus(200);
        $response->assertSee('Vues du profil');
        $response->assertSee('1');
        $response->assertSee($client->name);
    }

    public function test_pme_profile_can_update_social_links_and_business_details(): void
    {
        $pmeUser = User::create([
            'name' => 'Entreprise Test',
            'email' => 'pme2@example.com',
            'phone' => '775001123',
            'password' => 'password123',
            'role' => 'pme',
            'status' => 'active',
        ]);

        $pme = Pme::create([
            'user_id' => $pmeUser->id,
            'company_name' => 'Entreprise Test',
            'sector' => 'Électricité',
            'region' => 'Dakar',
            'whatsapp' => '775001123',
            'website' => 'https://example.com',
        ]);

        $response = $this->actingAs($pmeUser)->from(route('pme.profile'))->put(route('pme.profile.update'), [
            'company_name' => 'Entreprise Test',
            'sector' => 'Électricité',
            'region' => 'Dakar',
            'whatsapp' => '775001123',
            'website' => 'https://example.com',
            'description' => 'Nouvelle description',
            'address' => 'Sacré-Cœur 3',
            'facebook' => 'https://facebook.com/entreprise',
            'instagram' => 'https://instagram.com/entreprise',
            'tiktok' => 'https://tiktok.com/@entreprise',
            'opening_hours' => 'Lundi-Vendredi: 08:00-18:00',
            'gallery' => ['https://example.com/img1.jpg', 'https://example.com/img2.jpg'],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pmes', [
            'id' => $pme->id,
            'facebook' => 'https://facebook.com/entreprise',
            'instagram' => 'https://instagram.com/entreprise',
            'tiktok' => 'https://tiktok.com/@entreprise',
            'opening_hours' => 'Lundi-Vendredi: 08:00-18:00',
        ]);
    }
}
