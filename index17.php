<?php
// 17. Classe Mensagem com Email e SMS
class Mensagem {
    public function enviar() {
        echo "Enviando mensagem...";
    }
}

class Email extends Mensagem {
    public function enviar() {
        echo "Enviando Email!";
    }
}

class SMS extends Mensagem {
    public function enviar() {
        echo "Enviando SMS!";
    }
}

$m1 = new Email();
$m2 = new SMS();

$m1->enviar();
echo "<br>";
$m2->enviar();
?>
