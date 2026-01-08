
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!-- calcular salario con renta o afp y iss si es el minimo y mayor al minimo los 3 -->

    <form method="post">
    <label>Nombre:</label><br>
    <input type="text" name="Trabajador" required><br><br>

    <label>Salario:</label><br>
    <input type="number" id="salario" name="Salario" step="0.01" required><br><br>

    <div id="descuento_options" style="display:none">
    <label>Tipo de descuento :</label><br>
    <input type="radio" name="tipo_descuento" value="iss_afp"> ISS Y AFP<br>
    <input type="radio" name="tipo_descuento" value="renta"> Renta<br><br>
    </div>

    <button type="submit">Calcular</button>
</form>
<?php
function calcular_renta($salario) {
    if ($salario > 2038.11) {
        return $salario * 0.30;
    } elseif ($salario > 895.25) {
        return $salario * 0.20;
    } else {
        return $salario * 0.10;
    }
}

if (isset($_POST['Trabajador'], $_POST['Salario'])) {
    $salario = $_POST['Salario'];
    $trabajador = $_POST['Trabajador'];
    $descuento_total = 0;
    $detalle = "";
    if ($salario < 408.80) {
        if (!isset($_POST['tipo_descuento'])) {
            echo "<p style='color:red;'>Debes seleccionar el tipo de descuento.</p>";
        } else {
            $tipo = $_POST['tipo_descuento'];
            if ($tipo == 'iss_afp') {
                $afp = $salario * 0.0725;
                $iss = $salario * 0.03;
                $descuento_total = $afp + $iss;
                $detalle = "AFP: $ $afp, ISS: $ $iss";
            } else {
                $renta = $salario * 0.10;
                $descuento_total = $renta;
                $detalle = "Renta: $ $renta";
            }
        }
    } else {
        $afp = $salario * 0.0725;
        $iss = $salario * 0.03;
        $renta = calcular_renta($salario);
        $descuento_total = $afp + $iss + $renta;
        $detalle = "AFP: $ $afp, ISS: $ $iss, Renta: $ $renta";
    }
    
    $neto = $salario - $descuento_total;
    echo "<h2>Resultado</h2>";
    echo "Trabajador: $trabajador<br>";
    echo "Salario Bruto: $ $salario<br>";
    echo "Descuentos:  $detalle<br>";
    echo "Total Descuentos: $ $descuento_total<br>";
    echo "Salario Neto: $ $neto<br>";
}
?>
<script>
document.getElementById('salario').addEventListener('input', function() {
    var salario = parseFloat(this.value);
    var options = document.getElementById('descuento_options');
    if (salario <= 408.80 && !isNaN(salario) && salario > 0) {
        options.style.display = 'block';
    } else {
        options.style.display = 'none';
    }
});
</script>
</body>
</html>