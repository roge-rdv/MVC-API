<?php
namespace generic;

use Exception;

class Acao {
    
    public function executar($rotaConfig) {
        try {
            // 1. Verificar Autenticação
            if ($rotaConfig['auth']) {
                JWTAuth::validarToken();
            }

            // 2. Instanciar Controller
            $classe = "controller\\" . $rotaConfig['controller'];
            if (!class_exists($classe)) {
                throw new Exception("Controller não encontrado.");
            }

            $obj = new $classe();
            $metodo = $rotaConfig['method'];

            if (!method_exists($obj, $metodo)) {
                throw new Exception("Método não encontrado.");
            }

            // 3. Executar e Retornar
            $resultado = $obj->$metodo();
            
            // Se o controller já não cuspiu o JSON (o que não deveria), formatamos aqui
            if ($resultado instanceof Retorno) {
                echo $resultado->toJson();
            } else {
                echo json_encode($resultado);
            }

        } catch (Exception $e) {
            $code = $e->getCode() ?: 500;
            http_response_code($code);
            echo json_encode([
                "erro" => $e->getMessage(),
                "dados" => null
            ]);
        }
    }
}
?>