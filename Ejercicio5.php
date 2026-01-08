<?php

$valores = [12, 45, 7, 30, 22, 90, 15, 60];

$suma = 0;
foreach ($valores as $valor) {
    $suma += $valor;
}

$promedio = $suma / count($valores);

$mayoresAlPromedio = [];

foreach ($valores as $valor) {
    if ($valor > $promedio) {
        $mayoresAlPromedio[] = $valor;
    }
}

// Valores salida
echo "La suma de los valores es: $suma <br/>";
echo "El promedio de los valores es: " . round($promedio, 2) . "<br/>";
echo "Los valores mayores al promedio de " . round($promedio, 2) . " son: " . implode(", ", $mayoresAlPromedio) . "<br/>";