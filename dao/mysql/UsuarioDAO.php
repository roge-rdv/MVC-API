<?php
namespace dao\mysql;

use generic\MysqlFactory;
use PDOException;
use Exception;

class UsuarioDAO extends MysqlFactory {

    public function buscarPorEmail($email) {
        try {
            $sql = "SELECT id, nome, email, senha FROM usuarios WHERE email = :email";
            $params = [':email' => $email];
            
            $result = $this->banco->executar($sql, $params);
            
            if (count($result) > 0) {
                return $result[0];
            }
            return null;

        } catch (PDOException $e) {
            // Log do erro real no servidor (opcional)
            // error_log($e->getMessage()); 
            throw new Exception("Erro interno ao buscar usuário.");
        }
    }
}
?>