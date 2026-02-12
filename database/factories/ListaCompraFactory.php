<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ListaCompra>
 */
class ListaCompraFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "nombre_lista" => $this->faker->name(),
            "descripcion" => $this->faker->text(),
            "es_favorita" => $this->faker->boolean(),
            "id_user" => User::factory(),
        ];
    }
}
