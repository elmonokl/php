<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/CalculadoraDatos.php';

$datos = [3, 7.5, 2, 10, 4];
$calc = new CalculadoraDatos($datos);

echo "Máximo: " . $calc->obtenerMaximo() . PHP_EOL;
echo "Mínimo: " . $calc->obtenerMinimo() . PHP_EOL;
echo "Promedio: " . $calc->obtenerPromedio() . PHP_EOL;
