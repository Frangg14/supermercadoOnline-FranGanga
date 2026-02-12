<?php

namespace Database\Seeders;

use App\Models\ListaCompra;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ListaCompraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ListaCompra::factory(4)->hasUser()->create();
    }
}
