<?php
namespace service;

use dao\mysql\IdeiaDAO;
use Exception;

class IdeiaService {
    
    private $dao;

    public function __construct() {
        $this->dao = new IdeiaDAO();
    }

    public function listarIdeia() {
        try {
            return $this->dao->listar();
        } catch (Exception $e) {
            throw $e; // Repassa a exceção limpa do DAO
        }
    }
    
    public function inserir($titulo, $descricao) {
        try {
            if (empty($titulo) || empty($descricao)) {
                throw new Exception("Título e descrição são obrigatórios.");
            }
            return $this->dao->inserir($titulo, $descricao);
        } catch (Exception $e) {
            throw $e;
        }
    }
}
?>