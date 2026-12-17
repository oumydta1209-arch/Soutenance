<?php

namespace Database\Factories;

use App\Models\Pme;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pme>
 */
class PmeFactory extends Factory
{
    protected $model = Pme::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'company_name' => $this->faker->company(),
            'sector' => 'Informatique',
            'region' => 'Dakar',
            'ninea' => $this->faker->unique()->numerify('#########'),
            'whatsapp' => '770000000',
            'website' => 'https://example.com',
            'description' => 'Entreprise de test',
            'lat' => 14.7167,
            'lng' => -17.4677,
        ];
    }
}
