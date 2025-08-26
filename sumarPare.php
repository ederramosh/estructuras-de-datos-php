<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input = $_POST["numbers"];
        $input = trim($input);

        
        $numbers = explode(",", $input);
        $numbers = array_map('trim', $numbers);

        $sumEven = 0;
        $evens = [];

        foreach ($numbers as $num) {
            if (is_numeric($num)) {
                $intNumber = (int)$num;
                if ($intNumber % 2 == 0) {
                    $sumEven += $intNumber;
                    $evens[] = $intNumber;
                }
            }
        }

        echo "<h3>Números Pares Encontrados:</h3>";
        echo "<p>" . implode(", ", $evens) . "</p>";

        echo "<h3>Suma de Números Pares:</h3>";
        echo "<p>$sumEven</p>";
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma de Números Pares</title>
</head>
<body>
    <h2>Suma de Números Pares en un Array</h2>

    <form method="post">
        <label>Ingresa números enteros separados por comas:</label><br>
        <input type="text" name="numbers" placeholder="Ejemplo: 1,2,3,4,5,6" required><br><br>
        <input type="submit" value="Calcular Suma de Pares">
    </form>

    
</body>
</html>
