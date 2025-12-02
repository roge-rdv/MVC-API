<?php
namespace controller;

use generic\Controller;
use service\IdeiaService;
use Exception;

class Ideia extends Controller {
    
    private $service;

    public function __construct() {
        $this->service = new IdeiaService();
    }
    
    public function listar() {
        try {
            $resultado = $this->service->listarIdeia();
            return $this->response($resultado);
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
    
    public function inserir() {
        try {
            $input = $this->getJsonInput();
            
            $titulo = $input['titulo'] ?? null;
            $descricao = $input['descricao'] ?? null;

            $resultado = $this->service->inserir($titulo, $descricao);
            
            http_response_code(201); // Created
            return $this->response($resultado);
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
?>