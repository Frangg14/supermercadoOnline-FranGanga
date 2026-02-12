<?php

namespace Database\Seeders;

use App\Models\ItemsCarrito;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemsCarritoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ItemsCarrito::factory(10)->create();
    }
}
