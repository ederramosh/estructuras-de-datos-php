<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $text = $_POST["text"];
        $text = trim($text);

        $frecuency = [];

        for ($i = 0; $i < strlen($text); $i++) {
            $caracter = $text[$i];

            if (array_key_exists($caracter, $frecuency)) {
                $frecuency[$caracter]++;
            } else {
                $frecuency[$caracter] = 1;
            }
        }

        echo "<h3>Frecuencia de Caracteres:</h3>";
        echo "<ul>";
        foreach ($frecuency as $caracter => $amount) {
            echo "<li>'$caracter' = $amount</li>";
        }
        echo "</ul>";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frecuencia de Caracteres</title>
</head>
<body>
    <h2>Contador de Frecuencia de Caracteres</h2>

    <form method="post">
        <label>Ingresa una cadena de texto:</label><br>
        <input type="text" name="text" placeholder="Ejemplo: hola mundo" required><br><br>
        <input type="submit" value="Contar Caracteres">
    </form>
</body>
</html>
