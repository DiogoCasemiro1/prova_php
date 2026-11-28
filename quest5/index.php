<?php

$numeros = [7, 12, 3, 18, 25, 4, 10];

$maior = $numeros[0];
$menor = $numeros[0];

$par = 0;
$impar = 0;

$soma = 0;

foreach ($numeros as $n) {

    if ($n % 2 == 0) {
        $par++;
    } else {
        $impar++;
    }

    $soma += $n;

    if ($n > $maior) {
        $maior = $n;
    }

    if ($n < $menor) {
        $menor = $n;
    }
}

echo "Pares: $par <br>";
echo "Ímpares: $impar <br>";
echo "Soma: $soma <br>";
echo "Maior: $maior <br>";
echo "Menor: $menor <br>";

?>