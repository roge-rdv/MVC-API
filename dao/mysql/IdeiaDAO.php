<?php
namespace dao\mysql;

use dao\IIdeiaDAO;
use generic\MysqlFactory;
use PDOException;
use Exception;

class IdeiaDAO extends MysqlFactory implements IIdeiaDAO {
    
    public function listar() {
        try {
            $sql = "SELECT id, titulo, descricao, usuario_id, data_criacao FROM ideias ORDER BY id DESC";
            return $this->banco->executar($sql);
        } catch (PDOException $e) {
            throw new Exception("Erro ao listar ideias no banco de dados.");
        }
    }
    
    public function listarId($id) {
        try {
            $sql = "SELECT id, titulo, descricao, usuario_id FROM ideias WHERE id=:id";
            return $this->banco->executar($sql, [":id" => $id]);
        } catch (PDOException $e) {
            throw new Exception("Erro ao buscar ideia específica.");
        }
    }
    
    public function inserir($titulo, $descricao) {
        try {
            // Em uma API real com JWT, pegamos o ID do usuário do Token.
            // Aqui vou hardcode '1' ou pegar de um parametro, conforme estrutura simples.
            // O ideal é passar o ID do usuário autenticado.
            $sql = "INSERT INTO ideias (titulo, descricao, usuario_id) VALUES (:titulo, :descricao, 1)";
            $param = [
                ":titulo" => $titulo,
                ":descricao" => $descricao
            ];
            $this->banco->executar($sql, $param);
            return ["status" => "Sucesso", "mensagem" => "Ideia cadastrada"];
        } catch (PDOException $e) {
            throw new Exception("Erro ao cadastrar nova ideia.");
        }
    }
}
?>