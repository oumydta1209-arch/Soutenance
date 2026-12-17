<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegisterPmeNineaValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pme_registration_accepts_nine_digits(): void
    {
        $response = $this->post(route('register.pme'), [
            'company_name' => 'Entreprise Test',
            'email' => 'pme@example.com',
            'phone' => '775001122',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'sector' => 'Électricité',
            'region' => 'Dakar',
            'ninea' => '123456789',
            'whatsapp' => '775001122',
            'description' => 'Entreprise de test',
            'website' => 'https://example.com',
            'lat' => '14.7167',
            'lng' => '-17.4677',
        ]);

        $response->assertRedirect(
            route('dashboard.pme')
        );
    }

    #[DataProvider('invalidNineaProvider')]
    public function test_pme_registration_rejects_invalid_ninea(string $ninea): void
    {
        $response = $this->post(route('register.pme'), [
            'company_name' => 'Entreprise Test',
            'email' => 'pme@example.com',
            'phone' => '775001122',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'sector' => 'Électricité',
            'region' => 'Dakar',
            'ninea' => $ninea,
            'whatsapp' => '775001122',
        ]);

        $response->assertSessionHasErrors('ninea');
    }

    public static function invalidNineaProvider(): array
    {
        return [
            'letters and hyphens' => ['ABC-123-X'],
            'too short' => ['12345'],
            'too long' => ['1234567890'],
            'spaces' => ['123 45678'],
            'special characters' => ['12345678!'],
        ];
    }
}
