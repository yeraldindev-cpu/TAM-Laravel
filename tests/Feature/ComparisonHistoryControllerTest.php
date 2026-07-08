<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\HistorialComparacion;
use App\Models\Producto;
use App\Models\Role;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ComparisonHistoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_comparator_page_uses_relative_history_routes_for_ajax_requests(): void
    {
        $response = $this->get('/comparador');

        $response->assertOk();
        $response->assertSee('const HISTORY_BASE_PATH = (() => {', false);
        $response->assertSee('index: `${HISTORY_BASE_PATH}comparador/historial/data`', false);
        $response->assertSee('store: `${HISTORY_BASE_PATH}comparador/historial/data`', false);
        $response->assertSee('clear: `${HISTORY_BASE_PATH}comparador/historial/data`', false);
    }

    public function test_it_persists_a_four_product_comparison_in_the_database(): void
    {
        $role = Role::create(['nombre' => 'Cliente']);
        $user = User::create([
            'nombre_completo' => 'Usuario de prueba',
            'tipo_documento' => 'CC',
            'identificacion' => '1234567890',
            'fecha_nacimiento' => '1990-01-01',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'verificado' => true,
            'token_verificacion' => null,
            'user_name' => 'usuario_prueba',
            'foto_perfil' => null,
            'rol_id' => $role->id,
            'estado' => 1,
        ]);

        $categoria = Categoria::create(['descripcion' => 'Tecnología']);
        $subcategoria = Subcategoria::create([
            'descripcion' => 'Laptops',
            'categoria_id' => $categoria->id,
        ]);

        $products = collect();
        for ($i = 0; $i < 4; $i++) {
            $products->push(Producto::create([
                'subcategoria_id' => $subcategoria->id,
                'nombre' => "Producto {$i}",
                'descripcion' => "Descripción {$i}",
                'precio' => 1000000 + ($i * 100000),
                'costo' => 800000 + ($i * 100000),
                'stock' => 10,
                'caracteristicas_tecnicas' => json_encode(['ram' => '16 GB']),
                'imagen' => null,
            ]));
        }

        $response = $this->actingAs($user)->postJson(route('comparador.history.store'), [
            'signature' => 'test-signature',
            'product_ids' => $products->pluck('id')->all(),
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('historial_comparaciones', [
            'usuario_id' => $user->id,
            'detalle_comparacion' => 'test-signature',
            'producto_id_1' => $products[0]->id,
            'producto_id_2' => $products[1]->id,
            'producto_id_3' => $products[2]->id,
            'producto_id_4' => $products[3]->id,
        ]);

        $record = HistorialComparacion::query()->where('usuario_id', $user->id)->latest('id')->first();
        $this->assertNotNull($record);
        $this->assertSame($products[3]->id, $record->producto_id_4);
    }

    public function test_it_skips_history_persistence_when_comparison_contains_stale_product_ids(): void
    {
        $role = Role::create(['nombre' => 'Cliente']);
        $user = User::create([
            'nombre_completo' => 'Usuario de prueba',
            'tipo_documento' => 'CC',
            'identificacion' => '1234567891',
            'fecha_nacimiento' => '1990-01-01',
            'email' => 'test-stale@example.com',
            'password' => Hash::make('password123'),
            'verificado' => true,
            'token_verificacion' => null,
            'user_name' => 'usuario_prueba_stale',
            'foto_perfil' => null,
            'rol_id' => $role->id,
            'estado' => 1,
        ]);

        $categoria = Categoria::create(['descripcion' => 'Tecnología']);
        $subcategoria = Subcategoria::create([
            'descripcion' => 'Tablets',
            'categoria_id' => $categoria->id,
        ]);

        $product = Producto::create([
            'subcategoria_id' => $subcategoria->id,
            'nombre' => 'Producto vigente',
            'descripcion' => 'Descripción',
            'precio' => 1000000,
            'costo' => 800000,
            'stock' => 10,
            'caracteristicas_tecnicas' => json_encode(['ram' => '8 GB']),
            'imagen' => null,
        ]);

        $response = $this->actingAs($user)->postJson(route('comparador.history.store'), [
            'signature' => 'stale-signature',
            'product_ids' => [$product->id, 999999],
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'entry' => null,
                'deduped' => false,
                'skipped' => true,
            ]);

        $this->assertDatabaseMissing('historial_comparaciones', [
            'usuario_id' => $user->id,
            'detalle_comparacion' => 'stale-signature',
        ]);
    }
}
