<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejercicios PHP Interactivos</title>
</head>
<body>
    <h1>Ejercicios de Lógica en PHP</h1>

    <!-- FORMULARIO SERIE FIBONACCI -->
    <h2>Serie Fibonacci</h2>
    <form method="post">
        Cantidad de términos: <input type="number" name="fibonacci" min="1" required>
        <input type="submit" value="Generar Fibonacci">
    </form>

    <?php
    if (isset($_POST['fibonacci'])) {
        $n = intval($_POST['fibonacci']);
        $fib = [0, 1];
        for ($i = 2; $i < $n; $i++) {
            $fib[$i] = $fib[$i-1] + $fib[$i-2];
        }
        $fib = array_slice($fib, 0, $n);
        echo "<p>Serie Fibonacci ($n términos): " . implode(", ", $fib) . "</p>";
    }
    ?>

    <!-- FORMULARIO NÚMEROS PRIMOS -->
    <h2>Números Primos</h2>
    <form method="post">
        Número: <input type="number" name="primo" min="1" required>
        <input type="submit" value="Verificar Primo">
    </form>

    <?php
    if (isset($_POST['primo'])) {
        $num = intval($_POST['primo']);
        function esPrimo($n) {
            if ($n < 2) return false;
            for ($i = 2; $i <= sqrt($n); $i++) {
                if ($n % $i == 0) return false;
            }
            return true;
        }
        echo "<p>$num: " . (esPrimo($num) ? "Sí, es primo" : "No, no es primo") . "</p>";
    }
    ?>

    <!-- FORMULARIO PALÍNDROMOS -->
    <h2>Palíndromos</h2>
    <form method="post">
        Texto: <input type="text" name="palindromo" required>
        <input type="submit" value="Verificar Palíndromo">
    </form>

    <?php
    if (isset($_POST['palindromo'])) {
        $texto = $_POST['palindromo'];
        // Eliminamos espacios, acentos y convertimos a minúsculas
        $limpio = strtolower(preg_replace("/[^a-z0-9]/i", "", $texto));
        $esPalindromo = ($limpio === strrev($limpio));
        echo "<p>'$texto': " . ($esPalindromo ? "Sí, es palíndromo" : "No, no es palíndromo") . "</p>";
    }
    ?>
</body>
</html>
