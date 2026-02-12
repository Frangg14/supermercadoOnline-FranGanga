<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        $productos = [
            // Lácteos
            ['nombre' => 'Leche Entera', 'unidad' => 'litros', 'marca' => 'Pascual'],
            ['nombre' => 'Leche Desnatada', 'unidad' => 'litros', 'marca' => 'Central Lechera'],
            ['nombre' => 'Yogur Natural', 'unidad' => 'unidades', 'marca' => 'Danone'],
            ['nombre' => 'Queso Manchego', 'unidad' => 'kg', 'marca' => 'García Baquero'],

            // Panadería
            ['nombre' => 'Pan de Molde Integral', 'unidad' => 'unidades', 'marca' => 'Bimbo'],
            ['nombre' => 'Pan Baguette', 'unidad' => 'unidades', 'marca' => 'Panrico'],
            ['nombre' => 'Galletas María', 'unidad' => 'unidades', 'marca' => 'Fontaneda'],

            // Bebidas
            ['nombre' => 'Agua Mineral', 'unidad' => 'litros', 'marca' => 'Font Vella'],
            ['nombre' => 'Zumo de Naranja', 'unidad' => 'litros', 'marca' => 'Don Simón'],
            ['nombre' => 'Coca Cola', 'unidad' => 'litros', 'marca' => 'Coca-Cola'],
            ['nombre' => 'Cerveza', 'unidad' => 'litros', 'marca' => 'Mahou'],

            // Carnes
            ['nombre' => 'Pollo Entero', 'unidad' => 'kg', 'marca' => 'Carrefour'],
            ['nombre' => 'Jamón York', 'unidad' => 'kg', 'marca' => 'Oscar Mayer'],
            ['nombre' => 'Pechuga de Pavo', 'unidad' => 'kg', 'marca' => 'Campofrío'],

            // Frutas
            ['nombre' => 'Manzanas Golden', 'unidad' => 'kg', 'marca' => 'Sin Marca'],
            ['nombre' => 'Plátanos de Canarias', 'unidad' => 'kg', 'marca' => 'Sin Marca'],
            ['nombre' => 'Naranjas', 'unidad' => 'kg', 'marca' => 'Sin Marca'],

            // Verduras
            ['nombre' => 'Tomates Rama', 'unidad' => 'kg', 'marca' => 'Sin Marca'],
            ['nombre' => 'Lechuga Iceberg', 'unidad' => 'unidades', 'marca' => 'Sin Marca'],
            ['nombre' => 'Patatas', 'unidad' => 'kg', 'marca' => 'Sin Marca'],

            // Despensa
            ['nombre' => 'Arroz Blanco', 'unidad' => 'kg', 'marca' => 'SOS'],
            ['nombre' => 'Pasta Espagueti', 'unidad' => 'kg', 'marca' => 'Gallo'],
            ['nombre' => 'Aceite de Oliva Virgen', 'unidad' => 'litros', 'marca' => 'Carbonell'],
            ['nombre' => 'Atún en Lata', 'unidad' => 'unidades', 'marca' => 'Calvo'],
            ['nombre' => 'Tomate Frito', 'unidad' => 'unidades', 'marca' => 'Orlando'],

            // Congelados
            ['nombre' => 'Pizza Margarita', 'unidad' => 'unidades', 'marca' => 'Casa Tarradellas'],
            ['nombre' => 'Helado de Vainilla', 'unidad' => 'litros', 'marca' => 'Häagen-Dazs'],

            // Limpieza
            ['nombre' => 'Detergente Líquido', 'unidad' => 'litros', 'marca' => 'Ariel'],
            ['nombre' => 'Papel Higiénico', 'unidad' => 'unidades', 'marca' => 'Scottex'],
        ];

        $paises = ['España', 'Francia', 'Italia', 'Portugal', 'Alemania', 'Países Bajos'];

        $producto = $this->faker->randomElement($productos);

        return [
            'id_categoria' => Categoria::factory(),
            'nombre' => $producto['nombre'],
            'descripcion' => $this->faker->sentence(),
            'precio' => $this->faker->randomFloat(2, 0.50, 50.00),
            'stock' => $this->faker->numberBetween(0, 500),
            'unidad_medida' => $producto['unidad'],
            'marca' => $producto['marca'],
            'origen' => $this->faker->randomElement($paises),
            'disponible' => $this->faker->boolean(90), // 90% disponibles
        ];
    }
}
