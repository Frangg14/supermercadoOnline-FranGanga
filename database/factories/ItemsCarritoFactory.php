<?php

namespace Database\Factories;

use App\Models\Carrito;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ItemsCarrito>
 */
class ItemsCarritoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "cantidad" => $this->faker->randomDigit(),
            "id_carrito" => Carrito::factory()->create(),
            "id_producto" => Producto::factory()->create()
        ];
    }
}
