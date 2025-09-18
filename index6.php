<?php
// 6. Classe Livro com construtor
class Livro {
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }

    public function exibirDados() {
        echo "Livro: $this->titulo, Autor: $this->autor";
    }
}

$l = new Livro("O Senhor dos Anéis", "J.R.R. Tolkien");
$l->exibirDados();
?>
