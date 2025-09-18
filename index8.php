<?php
// 8. Classe Usuario com senha privada e método validarSenha
class Usuario {
    private $senha;

    public function __construct($senha) {
        $this->senha = $senha;
    }

    public function validarSenha($senhaDigitada) {
        return $this->senha === $senhaDigitada;
    }
}

$u = new Usuario("1234");

if ($u->validarSenha("1234")) {
    echo "Senha correta!";
} else {
    echo "Senha incorreta!";
}
?>
