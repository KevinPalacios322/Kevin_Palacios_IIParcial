<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $producto = new Producto();
        $producto->nombre = 'Producto 1';
        $producto->codigo = 'P001';
        $producto->precio = 10.99;
        $producto->stock = 100;
        $producto->save();

        

    }
}

