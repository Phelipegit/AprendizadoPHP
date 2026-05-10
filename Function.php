<?php

$nome = readline("Digite o nome");
$peso = readline("Digite o peso");
$altura = readline("Digite sua altura");
/*
Cálculo IMC - Exercício
*/
function calcularIMC($peso,$altura) {
    return $peso/($altura * $altura);
}

function classificarIMC($peso,$altura) {
    $imc = $peso / ($altura * $altura);

    if($imc < 18.5) {
        return "Abaixo do peso";
    }else if($imc > 18.5 && $imc < 24.9) {
        return "Peso normal";
    }else if($imc > 25 && $imc > 29.9) {
        return "Sobrepeso";
    }else {
        return "Obesidade";
    }
}

print($nome . ", seu IMC é " . calcularIMC($peso,$altura) . " - " . classificarIMC($peso,$altura));

?>