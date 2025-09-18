<?php
// 18. Polimorfismo com array de objetos Animal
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

$animais = [new Cachorro(), new Gato(), new Cachorro()];

foreach ($animais as $animal) {
    $animal->falar();
    echo "<br>";
}
?>
