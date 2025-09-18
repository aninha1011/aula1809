<?php
// 11. Classe Animal com subclasses Cachorro e Gato
class Animal {
    public function falar() {
        echo "Som genérico";
    }
}

class Cachorro extends Animal {
    public function falar() {
        echo "Au au!";
    }
}

class Gato extends Animal {
    public function falar() {
        echo "Miau!";
    }
}

$a1 = new Cachorro();
$a2 = new Gato();

$a1->falar();
echo "<br>";
$a2->falar();
?>
