<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Crear roles con guard 'api'
        Role::create(['name' => 'Admin', 'guard_name' => 'api']);
        Role::create(['name' => 'Usuario', 'guard_name' => 'api']);
        Role::create(['name' => 'Repartidor', 'guard_name' => 'api']);

        // Permisos Admin
        $admin = Role::findByName('Admin','api');
        $admin->givePermissionTo([
            'ver productos',
            'ver un producto',
            'crear producto',
            'editar producto',
            'eliminar producto',
            'ver detalle pedido',
            'crear detalle pedido',
            'editar detalle pedido',
            'ver usuario',
            'editar usuario',
            'eliminar usuario',
            'crear usuario',
        ]);

        // Permisos Usuario
        $usuario = Role::findByName('Usuario','api');
        $usuario->givePermissionTo([
            'ver productos',
            'ver un producto',
            'crear lista compra',
            'editar lista compra',
            'eliminar lista compra',
            'ver lista compra',
            'ver una direccion',
            'ver direcciones',
            'editar direccion',
            'eliminar direccion',
            'crear direccion',
            'ver detalle pedido',
            'ver pedido',
            'editar pedido',
            'eliminar pedido',
            'crear pedido',
            'ver carrito',
            'editar carrito',
            'eliminar carrito',
            'crear carrito',
            'ver producto carrito',
            'ver productos del carrito',
            'editar producto carrito',
            'eliminar producto carrito',
            'crear producto carrito',
            'ver usuario',
            'editar usuario',
            'eliminar usuario',
            'crear usuario',
        ]);

        // Permisos Repartidor
        $repartidor = Role::findByName('Repartidor','api');
        $repartidor->givePermissionTo([
            'ver detalle pedido',
            'ver pedido',
            'ver direcciones',
            'ver una direccion',
        ]);
    }
}
