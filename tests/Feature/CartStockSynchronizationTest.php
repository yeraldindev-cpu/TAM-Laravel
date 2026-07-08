<?php

namespace Tests\Feature;

use App\Models\Carrito;
use App\Models\Categoria;
use App\Models\DetalleCarrito;
use App\Models\Producto;
use App\Models\Role;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CartStockSynchronizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_to_cart_prevents_quantity_above_stock_when_item_already_exists(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct(stock: 3, price: 1000);

        $cart = Carrito::create([
            'usuario_id' => $user->id,
            'activo' => true,
        ]);

        $detail = DetalleCarrito::create([
            'carrito_id' => $cart->id,
            'producto_id' => $product->id,
            'cantidad' => 2,
            'subtotal' => 2000,
        ]);

        $this->actingAs($user)
            ->from('/catalogo')
            ->post(route('cart.add'), [
                'producto_id' => $product->id,
                'cantidad' => 2,
            ])
            ->assertRedirect('/catalogo')
            ->assertSessionHas('error', 'La cantidad solicitada supera el stock disponible.');

        $this->assertDatabaseHas('detalle_carrito', [
            'id' => $detail->id,
            'cantidad' => 2,
            'subtotal' => 2000,
        ]);
    }

    public function test_add_to_cart_accepts_quantity_when_reaching_exact_stock_limit(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct(stock: 3, price: 1000);

        $cart = Carrito::create([
            'usuario_id' => $user->id,
            'activo' => true,
        ]);

        $detail = DetalleCarrito::create([
            'carrito_id' => $cart->id,
            'producto_id' => $product->id,
            'cantidad' => 2,
            'subtotal' => 2000,
        ]);

        $this->actingAs($user)
            ->from('/catalogo')
            ->post(route('cart.add'), [
                'producto_id' => $product->id,
                'cantidad' => 1,
            ])
            ->assertRedirect('/catalogo')
            ->assertSessionHas('success', 'Producto agregado al carrito.');

        $this->assertDatabaseHas('detalle_carrito', [
            'id' => $detail->id,
            'cantidad' => 3,
            'subtotal' => 3000,
        ]);
    }

    public function test_update_cart_item_returns_422_when_quantity_exceeds_current_stock(): void
    {
        $user = $this->createUser();
        $product = $this->createProduct(stock: 2, price: 1000);

        $cart = Carrito::create([
            'usuario_id' => $user->id,
            'activo' => true,
        ]);

        $detail = DetalleCarrito::create([
            'carrito_id' => $cart->id,
            'producto_id' => $product->id,
            'cantidad' => 1,
            'subtotal' => 1000,
        ]);

        $this->actingAs($user)
            ->postJson(route('cart.update'), [
                'detalle_id' => $detail->id,
                'cantidad' => 3,
            ])
            ->assertStatus(422)
            ->assertJson([
                'message' => 'La cantidad no puede superar el stock disponible.',
                'stock' => 2,
            ]);

        $this->assertDatabaseHas('detalle_carrito', [
            'id' => $detail->id,
            'cantidad' => 1,
            'subtotal' => 1000,
        ]);
    }

    private function createUser(): User
    {
        $role = Role::firstOrCreate(['nombre' => 'Cliente']);
        $suffix = (string) now()->timestamp . random_int(1000, 9999);

        return User::create([
            'nombre_completo' => 'Usuario de prueba',
            'tipo_documento' => 'CC',
            'identificacion' => '10' . $suffix,
            'fecha_nacimiento' => '1990-01-01',
            'email' => 'stock.' . $suffix . '@example.com',
            'password' => Hash::make('password123'),
            'verificado' => true,
            'token_verificacion' => null,
            'user_name' => 'usuario_' . $suffix,
            'foto_perfil' => null,
            'rol_id' => $role->id,
            'estado' => 1,
        ]);
    }

    private function createProduct(int $stock, float $price): Producto
    {
        $category = Categoria::create([
            'descripcion' => 'Tecnologia ' . random_int(1000, 9999),
        ]);

        $subcategory = Subcategoria::create([
            'descripcion' => 'Laptops ' . random_int(1000, 9999),
            'categoria_id' => $category->id,
        ]);

        return Producto::create([
            'subcategoria_id' => $subcategory->id,
            'nombre' => 'Producto stock ' . random_int(1000, 9999),
            'descripcion' => 'Producto de prueba para stock',
            'precio' => $price,
            'costo' => $price * 0.8,
            'stock' => $stock,
            'caracteristicas_tecnicas' => json_encode(['ram' => '8 GB']),
            'imagen' => null,
        ]);
    }
}
