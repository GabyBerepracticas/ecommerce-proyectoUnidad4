<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PipelineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_pagina_principal_responde_correctamente(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_pagina_login_responde_correctamente(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_dashboard_requiere_autenticacion(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_incorrecto_muestra_error(): void
    {
        $response = $this->post('/login', [
            'usuario' => 'correo@incorrecto.com',
            'clave' => 'incorrecto',
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_usuario_autenticado_puede_acceder_al_dashboard(): void
    {
        $usuario = Usuario::factory()->create(['rol' => 'cliente']);

        $this->actingAs($usuario)->get('/dashboard')->assertStatus(200);
    }

    public function test_producto_se_almacena_en_base_de_datos(): void
    {
        $cliente = Usuario::factory()->create(['rol' => 'cliente']);
        $categoria = Categoria::create(['nombre' => 'Computo']);

        $this->actingAs($cliente)->post('/productos', [
            'nombre' => 'Teclado',
            'precio' => 500,
            'existencia' => 10,
            'categorias' => [$categoria->id],
        ]);

        $this->assertDatabaseHas('productos', ['nombre' => 'Teclado']);
    }
}