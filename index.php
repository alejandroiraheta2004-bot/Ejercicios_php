<?php

// Variables 
// $name = "Luis";
// $age = 25;
// $height = 1.78;
// $is_student = true;

// echo "Hola $name, <br/>";
// var_dump($name);
// print_r($age);

// Arreglos
// $arreglo1 = ["manzana", "pera", "naranja"];
// $arreglo2 = array("carro", "moto", "bicicleta");

// Arreglos asociativos

// $info = array(
//     "nombre" => "Luis",
//     "edad" => 21,
//     "ciudad" => "El Salvador" 
// );

// var_dump("<br/>",$info,"<br/>");
// print_r($info);
// echo ",ber/>";

 // Condicionales

// if ($age >= 18) {
//     echo "<br/> Mayor de edad <br/>";
// }else { 
//     echo "<br/> Menor de edad <br/>";
// }

// Bucles 
// $a=0;
// $i=0;

// while ($a <= 10) {
//     echo "<br/> tines $age años <br/>";
//     $a++;
// }

// for ($i=0; $i < 10; $i++) { 
//     echo "<br/> tines $age años <br/>";
// }

// foreach ($arreglo1 as $fruta) {
//     echo "<br/> $fruta <br/>";
// }

// $n= 5;
// $i=0;
// echo "Tabla de 5 <br/>";
// for ($i=0; $i <= 10; $i++) { 
//     echo "$n x $i = " . $n * $i . "<br/>";
// }

$N1= 0;
$N2= 1;
$n= 0;
$limit= 150;

echo "$N1 <br/>";
echo "$N2 <br/>";
for ($i=1; $n < $limit; $i++) {
    $n= $N1 + $N2;
    if ($n < $limit) {
        echo "$n <br/>";
    }
    $N1= $N2;
    $N2= $n;
}


$cambios = [
    "EUR" => 0.85,
    "GBP" => 0.75,
    "JPY" => 110.0,
    "AUD" => 1.35,
    "ARS" => 150.0,
    "MXN" => 20.0
];

$Datos = [
    "usd" => 15,
    "moneda" => ""
];

switch ($Datos["moneda"]) {
    case "EUR":
        $resultado = $Datos["usd"] * $cambios["EUR"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " EUR <br/>";
        break;
    case "GBP":
        $resultado = $Datos["usd"] * $cambios["GBP"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " GBP <br/>";
        break;
    case "JPY":
        $resultado = $Datos["usd"] * $cambios["JPY"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " JPY <br/>";
        break;
    case "AUD":
        $resultado = $Datos["usd"] * $cambios["AUD"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " AUD <br/>";
        break;
    case "ARS":
        $resultado = $Datos["usd"] * $cambios["ARS"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " ARS <br/>";
        break;
    case "MXN":
        $resultado = $Datos["usd"] * $cambios["MXN"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " MXN <br/>";
        break;
    default:
        $resultado = $Datos["usd"] * $cambios["MXN"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " MXN <br/>";
        $resultado = $Datos["usd"] * $cambios["ARS"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " ARS <br/>";
        $resultado = $Datos["usd"] * $cambios["AUD"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " AUD <br/>";
        $resultado = $Datos["usd"] * $cambios["JPY"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " JPY <br/>";
        $resultado = $Datos["usd"] * $cambios["GBP"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " GBP <br/>";
        $resultado = $Datos["usd"] * $cambios["EUR"];
        echo "<br/> " . $Datos["usd"] . " USD son " . $resultado . " EUR <br/>";
        break;
}
?>