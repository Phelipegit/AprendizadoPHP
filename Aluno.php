<?php
class Aluno {
    private string $nome;
    private int $idade;

    public function __construct(string $nome, int $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

    public function exibir() {
        echo $this->nome;
        echo $this->idade;
    }
    
    public function getNome() {
        return $nome;
    }

    public function getIdade() {
        return $idade;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }
}
?>