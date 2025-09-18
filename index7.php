<?php
// 7. Classe Funcionario com método para aumentar salário
class Funcionario {
    private $nome;
    private $salario;

    public function __construct($nome, $salario) {
        $this->nome = $nome;
        $this->salario = $salario;
    }

    public function aumentarSalario($percentual) {
        $this->salario += $this->salario * ($percentual / 100);
    }

    public function exibir() {
        echo "Funcionário: $this->nome - Salário: R$ $this->salario";
    }
}

$f = new Funcionario("Carlos", 2500);
$f->aumentarSalario(15);
$f->exibir();
?>
