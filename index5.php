<?php
// 5. Classe ContaBancaria com depositar e sacar
class ContaBancaria {
    public $saldo = 0;

    public function depositar($valor) {
        $this->saldo += $valor;
    }

    public function sacar($valor) {
        if ($valor <= $this->saldo) {
            $this->saldo -= $valor;
        } else {
            echo "Saldo insuficiente!<br>";
        }
    }

    public function exibirSaldo() {
        echo "Saldo atual: R$ $this->saldo<br>";
    }
}

$c = new ContaBancaria();
$c->depositar(1000);
$c->sacar(200);
$c->exibirSaldo();
?>
