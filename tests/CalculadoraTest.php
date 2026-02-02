<?php

use PHPUnit\Framework\TestCase;
use App\Calculadora;

class CalculadoraTest extends TestCase
{
   public function testDeSuma()
{
    // 1. ARRANGE: Crear el objeto
    $objeto = new Calculadora();
    
    // 2. ACT: Llamar al método
    $resultado = $objeto->sumar(2, 3);
    
    // 3. ASSERT: Verificar el resultado
    $this->assertEquals(5, $resultado);
}

}
