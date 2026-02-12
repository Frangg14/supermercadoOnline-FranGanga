<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Direccion>
 */
class DireccionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "calle" => $this->faker->address(),
            "ciudad" => $this->faker->city(),
            "provincia" => $this->faker->state,
            "cod_postal" => $this->faker->postcode(),
            "id_user" => User::factory()->create()
        ];
    }
}
