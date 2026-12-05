<?php

namespace Tests\Feature;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use ReflectionClass;
use ReflectionNamedType;
use Tests\TestCase;

class ModelosSitioTest extends TestCase
{
    public function test_relaciones_conservadas_apuntan_a_modelos_existentes(): void
    {
        $relaciones = 0;
        foreach (glob(app_path('Models/*.php')) as $archivo) {
            $clase = 'App\\Models\\'.basename($archivo, '.php');
            $modelo = new $clase;
            foreach ((new ReflectionClass($clase))->getMethods() as $metodo) {
                $tipo = $metodo->getReturnType();
                if ($metodo->getDeclaringClass()->getName() !== $clase
                    || ! $tipo instanceof ReflectionNamedType
                    || ! is_subclass_of($tipo->getName(), Relation::class)
                    || $metodo->getNumberOfRequiredParameters() !== 0) {
                    continue;
                }
                $relacion = $metodo->invoke($modelo);
                $this->assertInstanceOf(Model::class, $relacion->getRelated());
                $relaciones++;
            }
        }
        $this->assertGreaterThan(15, $relaciones);
    }
}
