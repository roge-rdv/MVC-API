<?php
namespace generic;

class Retorno {
    public $erro;
    public $dados;

    public function __construct($dados = null, $erro = null) {
        $this->dados = $dados;
        $this->erro = $erro;
    }

    public function toJson() {
        return json_encode([
            "erro" => $this->erro,
            "dados" => $this->dados
        ]);
    }
}
?>