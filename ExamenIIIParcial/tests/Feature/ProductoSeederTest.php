<?php

namespace Tests\Feature;

use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_ten_products_with_the_expected_fields(): void
    {
        $this->seed();

        $productos = Producto::query()->get();

        $this->assertCount(10, $productos);
        $this->assertTrue($productos->every(
            fn (Producto $producto): bool => filled($producto->nombre)
                && filled($producto->descripcion)
                && $producto->precio !== null
                && $producto->stock !== null,
        ));
    }
}
