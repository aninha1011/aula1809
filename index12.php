<?php
// 12. Classe Veiculo com subclasses Carro e Moto
class Veiculo {
    public $velocidadeMaxima;
}

class Carro extends Veiculo {
    public function exibir() {
        echo "Carro - Velocidade Máxima: $this->velocidadeMaxima km/h";
    }
}

class Moto extends Veiculo {
    public function exibir() {
        echo "Moto - Velocidade Máxima: $this->velocidadeMaxima km/h";
    }
}

$c = new Carro();
$c->velocidadeMaxima = 180;
$c->exibir();

echo "<br>";

$m = new Moto();
$m->velocidadeMaxima = 220;
$m->exibir();
?>
