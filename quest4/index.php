<?php

function calcular($a, $b, $operacao)
{

    $res = 0;

    switch ($operacao) {
        case $operacao == "+":
            $res = $a + $b;
            echo "$a + $b = $res";
            break;
        case $operacao == "-":
            $res = $a - $b;
            echo "$a - $b = $res";
            break;
        case $operacao == "*":
            $res = $a * $b;
            echo "$a X $b = $res";
            break;
        case $operacao == "/":
            if ($a > 0 && $b > 0) {
                $res = $a / $b;
                echo "$a / $b = $res";
            } else {
                echo "Erro: divisão por zero (0)";
            }
            break;
        default:
            echo "Operação $operacao inválida";
    }
}


calcular(10, 5, "$");