<?php
//suma de precios y mayores a 50 un 10% de descuento lista de precios con descuetos aplicados y la suma 
$precios = [30, 55, 80, 20, 100, 45, 60];
$suma = 0;
foreach ($precios as $precio) {
    $suma += $precio;
}
$preciosConDescuento = [];
foreach ($precios as $precio) {
    if ($precio > 50) {
        $descuento = $precio * 0.1;
        $precioConDescuento = $precio - $descuento;
        $preciosConDescuento[] = $precioConDescuento;
    } else {
        $preciosConDescuento[] = $precio;
    }
}
$sumaConDescuento = array_sum($preciosConDescuento);
echo "Precios con descuentos aplicados: " . implode(", ",array_map(function($p) { return "$" . number_format($p, 2); }, $preciosConDescuento)) . "<br/> Total:" . "$" .number_format($sumaConDescuento, 2);