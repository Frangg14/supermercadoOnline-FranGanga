<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'ver productos',
            'ver un producto',
            'crear producto',
            'editar producto',
            'eliminar producto',
            'ver lista compra',
            'crear lista compra',
            'editar lista compra',
            'eliminar lista compra',
            'ver direcciones',
            'ver una direccion',
            'crear direccion',
            'editar direccion',
            'eliminar direccion',
            'ver detalle pedido',
            'crear detalle pedido',
            'editar detalle pedido',
            'eliminar detalle pedido',
            'ver pedido',
            'crear pedido',
            'editar pedido',
            'eliminar pedido',
            'ver carrito',
            'crear carrito',
            'editar carrito',
            'eliminar carrito',
            'ver producto carrito',
            'ver productos del carrito',
            'crear producto carrito',
            'editar producto carrito',
            'eliminar producto carrito',
            'ver usuario',
            'crear usuario',
            'editar usuario',
            'eliminar usuario',
        ];

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
                'guard_name' => 'api'
            ]);
        }
        // Productos
        /*Permission::create(['name' => 'ver productos', 'guard_name' => 'api']);
        Permission::create(['name' => 'ver un producto', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear producto', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar producto', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar producto', 'guard_name' => 'api']);

        // Lista de Compra
        Permission::create(['name' => 'ver lista compra', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear lista compra', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar lista compra', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar lista compra', 'guard_name' => 'api']);

        // Direcciones
        Permission::create(['name' => 'ver direcciones', 'guard_name' => 'api']);
        Permission::create(['name' => 'ver una direccion', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear direccion', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar direccion', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar direccion', 'guard_name' => 'api']);

        // Detalle Pedido
        Permission::create(['name' => 'ver detalle pedido', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear detalle pedido', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar detalle pedido', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar detalle pedido', 'guard_name' => 'api']);

        // Pedidos
        Permission::create(['name' => 'ver pedido', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear pedido', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar pedido', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar pedido', 'guard_name' => 'api']);

        // Carrito
        Permission::create(['name' => 'ver carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar carrito', 'guard_name' => 'api']);

        // Items Carrito
        Permission::create(['name' => 'ver producto carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'ver productos del carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear producto carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar producto carrito', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar producto carrito', 'guard_name' => 'api']);

        // Usuarios
        Permission::create(['name' => 'ver usuario', 'guard_name' => 'api']);
        Permission::create(['name' => 'crear usuario', 'guard_name' => 'api']);
        Permission::create(['name' => 'editar usuario', 'guard_name' => 'api']);
        Permission::create(['name' => 'eliminar usuario', 'guard_name' => 'api']);*/
    }
}
