<?php
namespace generic;

class Rotas {
    private $rotas = [];

    public function __construct() {
        // [ Rota, Controller, Método, Requer Autenticação? ]
        
        // Auth
        $this->add('POST', 'login', 'Auth', 'login', false);

        // Ideias
        $this->add('GET', 'ideias', 'Ideia', 'listar', true); // Protegido
        $this->add('POST', 'ideias', 'Ideia', 'inserir', true); // Protegido
        // Adicione mais rotas conforme necessidade
    }

    private function add($metodoHttp, $rota, $controller, $metodoClass, $auth) {
        $this->rotas[$metodoHttp][$rota] = [
            'controller' => $controller,
            'method' => $metodoClass,
            'auth' => $auth
        ];
    }

    public function obterRota($metodoHttp, $caminho) {
        if (isset($this->rotas[$metodoHttp][$caminho])) {
            return $this->rotas[$metodoHttp][$caminho];
        }
        return null;
    }
}
?>