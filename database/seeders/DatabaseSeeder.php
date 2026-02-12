<?php

namespace Database\Seeders;

use App\Models\ListaCompra;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            /*RoleSeeder::class,*/
            UserSeeder::class,
            DireccionSeeder::class,
            ListaCompraSeeder::class,
            PedidoSeeder::class,
            CarritoSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            ItemsCarritoSeeder::class,
            DetallePedidoSeeder::class
        ]);
    }
}
