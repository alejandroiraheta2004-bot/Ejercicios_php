<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Años cumplidos</title>
</head>
<body>

<form method="post">
    <label>Ingresa tu edad:</label>
    <input type="number" name="edad" min="1" required>
    <button type="submit">Mostrar</button>
</form>

<?php
if (isset($_POST['edad'])) {
    $edad = intval($_POST['edad']);
    $aniosCumplidos = [];

    for ($i = 1; $i <= $edad; $i++) {
        $aniosCumplidos[] = $i;
    }

    echo "<h3>Años cumplidos:</h3>";
    echo "<ul>";
    foreach ($aniosCumplidos as $anio) {
        echo "<li>Año $anio</li>";
    }
    echo "</ul>";
}
?>

</body>
</html>
