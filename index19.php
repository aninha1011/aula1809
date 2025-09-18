<?php
// 19. Classe Loja com array de produtos
class Produto {
    public $nome;
    public $preco;

    public function __construct($nome, $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }
}

class Loja {
    public $produtos = [];

    public function adicionarProduto(Produto $produto) {
        $this->produtos[] = $produto;
    }

    public function listarProdutos() {
        foreach ($this->produtos as $p) {
            echo "Produto: $p->nome - R$ $p->preco<br>";
        }
    }
}

$l = new Loja();
$l->adicionarProduto(new Produto("Camiseta", 50));
$l->adicionarProduto(new Produto("Boné", 30));

$l->listarProdutos();
?>
