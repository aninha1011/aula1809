<?php
// 14. Classe Forma com subclasses Quadrado e Circulo
class Forma {
    public function calcularArea() {
        return 0;
    }
}

class Quadrado extends Forma {
    public $lado;

    public function calcularArea() {
        return $this->lado * $this->lado;
    }
}

class Circulo extends Forma {
    public $raio;

    public function calcularArea() {
        return pi() * pow($this->raio, 2);
    }
}

$q = new Quadrado();
$q->lado = 4;
echo "Área do quadrado: " . $q->calcularArea() . "<br>";

$c = new Circulo();
$c->raio = 3;
echo "Área do círculo: " . round($c->calcularArea(), 2);
?>
