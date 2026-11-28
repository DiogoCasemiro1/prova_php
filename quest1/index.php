<?php 

$idades = [5, 15, 30, 70, -2];

foreach ($idades as $age) {

    if ($age >= 0 && $age <= 11) {
        echo "$age anos: CRIANÇA <br>";
    } elseif ($age >= 12 && $age <= 17) {
        echo "$age anos: ADOLESCENTE <br>";
    } elseif ($age >= 18 && $age <= 59) {
        echo "$age anos: ADULTO <br>";
    } elseif ($age >= 60) {
        echo "$age anos: IDOSO <br>";
    } else {
        echo "$age anos: IDADE INVÁLIDA <br>";
    }


}


?>