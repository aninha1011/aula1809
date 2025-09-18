<?php
// 1. Classe Pessoa com nome e idade
class Pessoa {
    public $nome;
    public $idade;
}

$p1 = new Pessoa();
$p1->nome = "Maria";
$p1->idade = 20;

echo "Nome: $p1->nome <br>";
echo "Idade: $p1->idade anos";
?>
