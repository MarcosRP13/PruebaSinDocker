<?php

require __DIR__ . '/vendor/autoload.php';

use App\Calculadora;

$calc = new Calculadora();
echo $calc->sumar(2, 3);
echo "\n";