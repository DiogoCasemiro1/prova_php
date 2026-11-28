<?php 

$estoque = [
    'Arroz'  => 12,
    'Feijão' => 3,
    'Açúcar' => 0,
    'Café'   => 7,
    'Leite'  => 4,
];

foreach ($estoque as $produto => $qtd) {

    if ($qtd == 0) {
        echo "$produto: EM FALTA ($qtd) <br>";
    } elseif ($qtd < 5) {
        echo "$produto: ESTOQUE BAIXO ($qtd) <br>";
    } else {
        echo "$produto: OK ($qtd) <br>";
    }

}

?>