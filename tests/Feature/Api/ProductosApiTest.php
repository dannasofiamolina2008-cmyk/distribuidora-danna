<?php

namespace Tests\Feature\Api;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductosApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_estado_api_devuelve_ok_y_fecha(): void
    {
        $this->getJson('/api/v1/estado')->assertOk()->assertJsonPath('ok', true)->assertJsonStructure(['ok', 'fecha']);
    }

    public function test_productos_requiere_token(): void
    {
        $this->getJson('/api/v1/productos')->assertUnauthorized();
    }

    public function test_usuario_autenticado_puede_listar_productos_con_paginacion(): void
    {
        $usuario = User::factory()->create();
        Sanctum::actingAs($usuario);
        Producto::create(['nombre' => 'Detergente', 'sku' => 'TEST-01', 'precio_cop' => 8500, 'stock' => 9, 'activo' => true]);

        $this->getJson('/api/v1/productos')->assertOk()->assertJsonStructure(['data' => [['id', 'nombre', 'sku', 'precio_cop', 'stock', 'activo']], 'links', 'meta']);
    }

    public function test_filtro_buscar_funciona(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Producto::create(['nombre' => 'Café molido', 'sku' => 'CAFE-1', 'precio_cop' => 18000, 'stock' => 20, 'activo' => true]);
        Producto::create(['nombre' => 'Jabón líquido', 'sku' => 'ASEO-1', 'precio_cop' => 7000, 'stock' => 10, 'activo' => true]);

        $this->getJson('/api/v1/productos?buscar=café')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.sku', 'CAFE-1');
    }

    public function test_rutas_de_la_guia_sin_prefijo_v1_funcionan(): void
    {
        $this->getJson('/api/estado')->assertOk()->assertJsonPath('ok', true);
        $this->getJson('/api/productos')->assertUnauthorized();
    }

    public function test_sin_accept_json_la_api_responde_json_401_y_no_redirige(): void
    {
        $this->get('/api/productos')->assertStatus(401)->assertHeader('Content-Type', 'application/json');
    }

    public function test_login_entrega_token_y_crear_producto_devuelve_201(): void
    {
        $user = User::factory()->create(['email' => 'v@danna.local', 'password' => 'Danna123!']);
        $token = $this->postJson('/api/login', ['email' => 'v@danna.local', 'password' => 'Danna123!'])
            ->assertOk()->json('token');

        $this->withToken($token)->postJson('/api/productos', ['nombre' => 'Jabón', 'sku' => 'J-1', 'precio_cop' => 5000, 'stock' => 3])
            ->assertCreated();
        $this->withToken($token)->postJson('/api/productos', ['nombre' => ''])->assertUnprocessable();
    }
}
