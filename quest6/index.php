<?php

$salarios = [
    'Lucas'  => 1800.00,
    'Paula'  => 3500.00,
    'Renato' => 5200.00,
    'Sofia'  => 2000.00,
];

$reajuste = 0;
$valor_form = 0;
$nova_folha = 0;

foreach ($salarios as $nome => $valor) {

    if ($valor <= 2000) {
        $reajuste = $valor + ($valor * 0.15);
        $valor_form = number_format($reajuste, 2, ",", ".");
        $nova_folha += $reajuste;
        echo "$nome teve reajuste de 15%, seu novo salário R$$valor_form <br>";
    } elseif ($valor <= 4000) {
        $reajuste = $valor + ($valor * 0.10);
        $valor_form = number_format($reajuste, 2, ",", ".");
        $nova_folha += $reajuste;
        echo "$nome teve reajuste de 10%, seu novo salário R$$valor_form <br>";
    } else {
        $reajuste = $valor + ($valor * 0.05);
        $valor_form = number_format($reajuste, 2, ",", ".");
        $nova_folha += $reajuste;
        echo "$nome teve reajuste de 5%, seu novo salário R$$valor_form <br>";
    }

}

$format_folha = number_format($nova_folha, 2, ",", ".");

echo "Nova folha de pagamento: R$$format_folha";

?>