<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input = $_POST["numbers"];
        $input = trim($input);

        $arrayOriginal = explode(",", $input);

        $arrayOriginal = array_map('trim', $arrayOriginal);

        $arrayInvertido = array_reverse($arrayOriginal);

        echo "<h3>Lista Original:</h3>";
        echo "<p>" . implode(", ", $arrayOriginal) . "</p>";

        echo "<h3>Lista Invertida:</h3>";
        echo "<p>" . implode(", ", $arrayInvertido) . "</p>";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Invertida en PHP</title>
</head>
<body>
    <h2>Lista Invertida</h2>

    <form method="post">
        <label>Ingresa números separados por comas:</label><br>
        <input type="text" name="numbers" placeholder="Ejemplo: 1,2,3,4,5" required><br><br>
        <input type="submit" value="Invertir Lista">
    </form>
</body>
</html>
