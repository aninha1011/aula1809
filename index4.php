<?php
// 4. Classe Produto com método para aplicar desconto
class Produto {
    public $nome;
    public $preco;

    public function aplicarDesconto($percentual) {
        $this->preco -= $this->preco * ($percentual / 100);
    }
}

$p = new Produto();
$p->nome = "Notebook";
$p->preco = 3000;

$p->aplicarDesconto(10);

echo "Produto: $p->nome <br>";
echo "Preço com desconto: R$ $p->preco";
?>
