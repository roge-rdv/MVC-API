<?php
namespace controller;

use generic\Controller;
use generic\JWTAuth;
use dao\mysql\UsuarioDAO;
use Exception;

class Auth extends Controller {

    public function login() {
        try {
            $input = $this->getJsonInput();
            
            if (!isset($input['email']) || !isset($input['senha'])) {
                return $this->error("E-mail e senha são obrigatórios.", 400);
            }

            $dao = new UsuarioDAO();
            $usuario = $dao->buscarPorEmail($input['email']);

            // Verifica se usuário existe e se a senha confere
            // Nota: No seu banco de teste as senhas estão em hash BCRYPT ($2y$10...)
            if (!$usuario || !password_verify($input['senha'], $usuario['senha'])) {
                return $this->error("Credenciais inválidas.", 401);
            }

            // Gerar Token
            $tokenPayload = [
                'id' => $usuario['id'],
                'nome' => $usuario['nome'],
                'email' => $usuario['email']
            ];
            
            $jwt = JWTAuth::criarToken($tokenPayload);

            return $this->response([
                "token" => $jwt,
                "tipo" => "Bearer",
                "expira_em" => 3600
            ]);

        } catch (Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }
}
?>