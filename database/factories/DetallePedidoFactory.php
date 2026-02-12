<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetallePedido>
 */
class DetallePedidoFactory extends Factory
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
            "precio_unitario" => $this->faker->randomFloat(2, 1, 500),
            "subtotal" => $this->faker->randomFloat(2, 1, 500),
            "id_pedido" => Pedido::factory()->create(),
            "id_producto" => Producto::factory()->create()
        ];
    }
}
