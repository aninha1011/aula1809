<?php
// 16. Classe Pagamento com subclasses
class Pagamento {
    public function processar() {
        echo "Processando pagamento genérico";
    }
}

class CartaoCredito extends Pagamento {
    public function processar() {
        echo "Pagamento via cartão de crédito aprovado!";
    }
}

class Boleto extends Pagamento {
    public function processar() {
        echo "Boleto gerado. Aguardando pagamento.";
    }
}

$p1 = new CartaoCredito();
$p1->processar();

echo "<br>";

$p2 = new Boleto();
$p2->processar();
?>
