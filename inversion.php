<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inversión anual</title>
</head>
<body>

<form method="post">
    <label>Cantidad a invertir:</label><br>
    <input type="number" name="capital" step="0.01" required><br><br>

    <label>Interés anual (%):</label><br>
    <input type="number" name="interes" step="0.01" required><br><br>

    <label>Número de años:</label><br>
    <input type="number" name="anios" min="1" required><br><br>

    <button type="submit">Calcular</button>
</form>

<?php
if (isset($_POST['capital'], $_POST['interes'], $_POST['anios'])) {

    $capitalInicial = floatval($_POST['capital']);
    $interes = floatval($_POST['interes']) / 100; 
    $anios = intval($_POST['anios']);

    $capitalPorAnio = [];
    $capitalActual = $capitalInicial;

    for ($i = 1; $i <= $anios; $i++) {
        $capitalActual += $capitalActual * $interes;
        $capitalPorAnio[$i] = $capitalActual;
    }

    echo "<h3>Capital obtenido por año</h3>";
    echo "<ul>";
    foreach ($capitalPorAnio as $anio => $capital) {
        echo "<li>Año $anio: $" . number_format($capital, 2) . "</li>";
    }
    echo "</ul>";
}
?>

</body>
</html>
