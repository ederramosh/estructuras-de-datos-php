<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $rows = (int)$_POST["rows"];

        echo "<h3>Patrón de Pirámide:</h3>";
        echo "<pre>";

        for ($i = 1; $i <= $rows; $i++) {
            
            for ($j = 1; $j <= $rows - $i; $j++) {
                echo " ";
            }

            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "*";
            }

            echo "\n";
        }

        echo "</pre>";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pirámide de Asteriscos</title>
</head>
<body>
    <h2>Pirámide de Asteriscos con Bucles Anidados</h2>

    <form method="post">
        <label>Ingresa el número de filas:</label><br>
        <input type="number" name="rows" min="1" required><br><br>
        <input type="submit" value="Generar Pirámide">
    </form>
</body>
</html>