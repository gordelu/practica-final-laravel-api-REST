<?php

namespace Database\Factories;

use App\Models\Academy;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Academy>
 */
class AcademyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),   // si no se indica (con ->for($user)), crea un usuario nuevo
            'name'        => 'Academia ' . fake()->city(),
            'description' => fake()->sentence(),
            'address'     => fake()->streetAddress(),
            'phone'       => fake()->numerify('9########'),   // 9 cifras: cabe en el string(20) de la migración
            'email'       => fake()->companyEmail(),
        ];
    }
}
