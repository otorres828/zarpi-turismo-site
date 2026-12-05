<?php

namespace Tests\Feature;

use App\Livewire\PoliticasEmpresa;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class PoliticasEmpresaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Schema::create('empresas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->string('nombre');
            $tabla->text('politicas')->nullable();
        });
        DB::table('empresas')->insert([
            'id' => 49,
            'nombre' => 'Empresa de prueba',
            'politicas' => '<h2>Embarque</h2><p>Llega con tu documento.</p><ul><li>Equipaje permitido.</li></ul><table><tr><td>Condición</td></tr></table>',
        ]);
    }

    public function test_pagina_publica_muestra_politicas_formateadas_de_la_empresa(): void
    {
        $this->get(route('politicas.empresa', ['empresa_id' => 49]))
            ->assertOk()->assertSee('Empresa de prueba')->assertSee('Políticas de Embarque y Desembarque')
            ->assertSee('<h2>Embarque</h2>', false)->assertSee('<li>Equipaje permitido.</li>', false)
            ->assertSee('<td>Condición</td>', false);
        $this->get('/politicas/empresa/999')->assertNotFound();
        $this->get('/politicas/empresa/invalido')->assertNotFound();
    }

    public function test_sin_politicas_muestra_estado_vacio_y_no_ejecuta_html_activo(): void
    {
        DB::table('empresas')->where('id', 49)->update(['politicas' => null]);
        Livewire::test(PoliticasEmpresa::class, ['empresa_id' => 49])
            ->assertSee('todavía no ha publicado sus políticas');
        DB::table('empresas')->where('id', 49)->update(['politicas' => '<script>alert(1)</script><p onclick="alert(2)">Texto permitido</p><a href="javascript:alert(3)">Peligroso</a><a href="https://example.com/politicas" onmouseover="alert(4)">Enlace válido</a><iframe src="https://example.com"></iframe>']);
        Livewire::test(PoliticasEmpresa::class, ['empresa_id' => 49])
            ->assertSee('Texto permitido')->assertSee('Enlace válido')
            ->assertSet('politicas', function ($html) {
                return !str_contains($html, '<script') && !str_contains($html, 'onclick')
                    && !str_contains($html, 'onmouseover') && !str_contains($html, 'javascript:')
                    && !str_contains($html, '<iframe') && str_contains($html, 'href="https://example.com/politicas"');
            });
    }
}
