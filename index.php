<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicios en PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #4A90E2;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            margin: 20px auto;
            max-width: 700px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #4A90E2;
            margin-top: 0;
        }
        code {
            background: #eee;
            padding: 2px 6px;
            border-radius: 4px;
            color: #d6336c;
        }
        ul {
            line-height: 1.6;
        }
    </style>
</head>
<body>

<h1>Ejercicios en PHP</h1>

<?php

//  Serie Fibonacci

function generarFibonacci($n) {
    $serie = [];
    if ($n <= 0) return $serie;

    $serie[] = 0;
    if ($n > 1) $serie[] = 1;

    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }
    return $serie;
}


// Números Primos

function esPrimo($numero) {
    if ($numero < 2) return false;
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i === 0) return false;
    }
    return true;
}


// Palíndromos

function esPalindromo($texto) {
    $texto = strtolower(str_replace(' ', '', $texto));
    return $texto === strrev($texto);
}

// ====== Ejemplos ======
$fibonacci = generarFibonacci(10);
$numeroPrimo = 29;
$palabra = "Anita lava la tina";
?>

<!-- Resultado Fibonacci -->
<div class="card">
    <h2>Serie Fibonacci</h2>
    <p>Primeros <code>10</code> términos:</p>
    <ul>
        <?php foreach ($fibonacci as $term) : ?>
            <li><?= $term ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Resultado Números Primos -->
<div class="card">
    <h2> Número Primo</h2>
    <p>¿El número <code><?= $numeroPrimo ?></code> es primo?</p>
    <p><strong><?= esPrimo($numeroPrimo) ? "✅ Sí, es primo" : "❌ No, no es primo" ?></strong></p>
</div>

<!-- Resultado Palíndromo -->
<div class="card">
    <h2> Palíndromo</h2>
    <p>¿La frase <code><?= $palabra ?></code> es un palíndromo?</p>
    <p><strong><?= esPalindromo($palabra) ? "✅ Sí, es palíndromo" : "❌ No, no es palíndromo" ?></strong></p>
</div>

</body>
</html>
