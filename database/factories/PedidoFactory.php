<?php

namespace Database\Factories;

use App\Models\Direccion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pedido>
 */
class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "fecha_pedido" => $this->faker->date(),
            "subtotal" => $this->faker->randomFloat(2, 1, 500),
            "costo_envio" => $this->faker->randomFloat(2, 1, 500),
            "costo_total" => $this->faker->randomFloat(2, 1, 500),
            "estado" => $this->faker->randomElement(['pendiente','en_preparacion','enviado','entregado','cancelado']),
            "metodo_pago" => $this->faker->randomElement(['tarjeta','transferencia','paypal','contra_reembolso']),
            "fecha_entrega_estimada" => $this->faker->date(),
            "fecha_entrega_real" => $this->faker->date(),
            "id_user" => User::factory()->create(),
            "id_direccion" => Direccion::factory()->create()
        ];
    }
}
