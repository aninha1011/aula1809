<?php
// 3. Classe Aluno com getters e setters
class Aluno {
    private $nome;
    private $nota;

    public function setNome($n) {
        $this->nome = $n;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNota($nota) {
        $this->nota = $nota;
    }

    public function getNota() {
        return $this->nota;
    }
}

$a1 = new Aluno();
$a1->setNome("João");
$a1->setNota(9.5);

echo "Aluno: " . $a1->getNome() . "<br>";
echo "Nota: " . $a1->getNota();
?>
