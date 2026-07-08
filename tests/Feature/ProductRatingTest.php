<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRatingTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_rate_a_product_after_purchase_and_update_the_previous_rating(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['descripcion' => 'Tecnología']);
        $subcategoria = Subcategoria::create(['categoria_id' => $categoria->id, 'descripcion' => 'Laptops']);
        $product = Producto::create([
            'subcategoria_id' => $subcategoria->id,
            'nombre' => 'Laptop Test',
            'descripcion' => 'Laptop para pruebas',
            'precio' => 1000000,
            'costo' => 800000,
            'stock' => 10,
            'caracteristicas_tecnicas' => json_encode(['ram' => '8 GB']),
            'imagen' => null,
        ]);

        $pedido = Pedido::create([
            'usuario_id' => $user->id,
            'cod_factura' => '100001',
            'fecha' => now()->toDateString(),
            'canal_venta' => 'Checkout MVP',
            'valor' => 100000,
            'estado_actual' => Pedido::ESTADO_ENTREGADO,
            'historial_estados' => [[
                'estado' => Pedido::ESTADO_ENTREGADO,
                'fecha_hora' => now()->toIso8601String(),
                'descripcion' => 'Pedido entregado',
            ]],
        ]);

        DetallePedido::create([
            'pedido_id' => $pedido->id,
            'producto_id' => $product->id,
            'cantidad' => 1,
            'valor_producto' => 100000,
            'iva_porcentaje' => 19,
            'subtotal' => 100000,
            'iva' => 19000,
            'total' => 119000,
        ]);

        $this->actingAs($user);

        $this->postJson(route('products.ratings.store', $product), ['puntuacion' => 5])
            ->assertOk();

        $this->assertDatabaseHas('calificaciones', [
            'producto_id' => $product->id,
            'usuario_id' => $user->id,
            'puntuacion' => 5,
        ]);

        $this->postJson(route('products.ratings.store', $product), ['puntuacion' => 4])
            ->assertOk();

        $this->assertDatabaseCount('calificaciones', 1);
        $this->assertDatabaseHas('calificaciones', [
            'producto_id' => $product->id,
            'usuario_id' => $user->id,
            'puntuacion' => 4,
        ]);
    }

    public function test_user_who_never_bought_the_product_cannot_rate_it(): void
    {
        $user = User::factory()->create();
        $categoria = Categoria::create(['descripcion' => 'Tecnología']);
        $subcategoria = Subcategoria::create(['categoria_id' => $categoria->id, 'descripcion' => 'Laptops']);
        $product = Producto::create([
            'subcategoria_id' => $subcategoria->id,
            'nombre' => 'Laptop Test',
            'descripcion' => 'Laptop para pruebas',
            'precio' => 1000000,
            'costo' => 800000,
            'stock' => 10,
            'caracteristicas_tecnicas' => json_encode(['ram' => '8 GB']),
            'imagen' => null,
        ]);

        $this->actingAs($user);

        $this->postJson(route('products.ratings.store', $product), ['puntuacion' => 5])
            ->assertStatus(422);
    }
}
