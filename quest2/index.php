<?php

$dias = [1, 4, 7, 9];

foreach ($dias as $d) {

    switch ($d) {
        case 1:
            echo "Domingo (fim de semana) <br>";
            break;
        case 2:
            echo "Segunda (dia útil) <br>";
            break;
        case 3:
            echo "Terça (dia útil) <br>";
            break;
        case 4:
            echo "Quarta (dia útil) <br>";
            break;
        case 5:
            echo "Quinta (dia útil) <br>";
            break;
        case 6:
            echo "Sexta (dia útil) <br>";
            break;
        case 7:
            echo "Sábado (fim de semana) <br>";
            break;
        default:
            echo "Dia Inválido <br>";
            break;
    }


}
