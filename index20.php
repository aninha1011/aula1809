<?php
// 20. Classe Biblioteca com array de livros
class Livro {
    public $titulo;
    public $autor;

    public function __construct($titulo, $autor) {
        $this->titulo = $titulo;
        $this->autor = $autor;
    }
}

class Biblioteca {
    public $livros = [];

    public function adicionarLivro(Livro $livro) {
        $this->livros[] = $livro;
    }

    public function listarLivros() {
        foreach ($this->livros as $l) {
            echo "Livro: $l->titulo - Autor: $l->autor<br>";
        }
    }
}

$b = new Biblioteca();
$b->adicionarLivro(new Livro("Dom Casmurro", "Machado de Assis"));
$b->adicionarLivro(new Livro("1984", "George Orwell"));

$b->listarLivros();
?>
