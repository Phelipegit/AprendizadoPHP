<?php
class Produto {
    private string $nome;

    private float $preco;

    private int $estoque;

    public function __construct(string $nome,float $preco,int $estoque) {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function getEstoque() {
        return $this->estoque;
    }
}
?>