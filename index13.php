<?php
// 13. Classe Funcionario com subclasses Gerente e Estagiario
class Funcionario {
    public $nome;
    public $salario;

    public function __construct($nome, $salario) {
        $this->nome = $nome;
        $this->salario = $salario;
    }

    public function calcularBonus() {
        return 0;
    }
}

class Gerente extends Funcionario {
    public function calcularBonus() {
        return $this->salario * 0.2;
    }
}

class Estagiario extends Funcionario {
    public function calcularBonus() {
        return $this->salario * 0.05;
    }
}

$g = new Gerente("Paula", 5000);
$e = new Estagiario("Lucas", 1200);

echo "Gerente {$g->nome} - Bônus: R$ {$g->calcularBonus()}<br>";
echo "Estagiário {$e->nome} - Bônus: R$ {$e->calcularBonus()}";
?>
