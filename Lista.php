<?php
require_once "Aluno.php";
require_once "Produto.php";
/*
TRATAMENTO ALEATORIO DE UMA LISTA
$nums = [2,34,5,6,3,2,new Aluno("Phelipe",59)];
foreach($nums as $num) {
    if($num instanceof Aluno) {
        echo "OK";
    } else {
        print($num . " ");
    }
}
*/
$produtos = [new Produto("Arroz",28.49,4),new Produto("Feijão",19.43,9),new Produto("Batata",5.99,19)];
$maisBarato = $produtos[0];
foreach($produtos as $produto) {
    print($produto->getNome() . " Valor = " . $produto->getPreco() . " R$" . "\n");

    if($produto->getEstoque() > 0) {
        print($produto->getNome() . " tem estoque maior que 0" . "\n");
    }
    if($maisBarato->getPreco() > $produto->getPreco()) {
        $maisBarato = $produto;
    }
}
$EstoqueMaiorQue0 = array_filter($produtos,fn($p) => $p->getEstoque() > 0);

foreach($EstoqueMaiorQue0 as $produto) {
    print("O produto " . $produto->getNome() . " tem estoque maior que 0 " . "\n");
}
?>