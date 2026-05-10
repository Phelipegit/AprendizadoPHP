<?php
require "Aluno.php";

$ok = new Aluno("Phelipe",19);

zzz($ok);

 function zzz(Aluno $aluno) {
    if($aluno->getIdade() >= 18) {
        echo "Maior";
    } else {
        echo "Menor";
    }
}
?>