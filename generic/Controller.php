<?php
namespace generic;

class Controller {
    
    /**
     * Recupera o JSON enviado no corpo da requisição (Raw Body)
     */
    protected function getJsonInput() {
        $json = file_get_contents('php://input');
        return json_decode($json, true);
    }

    /**
     * Resposta de Sucesso Padrão
     */
    protected function response($dados) {
        return new Retorno($dados, null);
    }

    /**
     * Resposta de Erro Padrão
     */
    protected function error($mensagem, $code = 400) {
        http_response_code($code);
        return new Retorno(null, $mensagem);
    }
}
?>