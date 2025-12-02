<?php
namespace generic;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JWTAuth {
    private static $secret_key = "S3cr3t_K3y_Sup3r_S3gur4_@2025"; // Em prod, use ENV vars
    private static $algorithm = 'HS256';

    public static function criarToken($dados) {
        $payload = [
            "iss" => "localhost",
            "aud" => "localhost",
            "iat" => time(),
            "exp" => time() + (60 * 60), // 1 hora
            "data" => $dados
        ];

        return JWT::encode($payload, self::$secret_key, self::$algorithm);
    }

    public static function validarToken() {
        $headers = apache_request_headers();
        
        // Tratamento para diferentes casos de headers (Nginx/Apache)
        $authHeader = null;
        if (isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
        } elseif (isset($headers['authorization'])) {
            $authHeader = $headers['authorization'];
        }

        if (!$authHeader) {
            throw new Exception("Token não fornecido.", 401);
        }

        $matches = [];
        if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
            throw new Exception("Formato de token inválido.", 401);
        }

        $jwt = $matches[1];

        try {
            $decoded = JWT::decode($jwt, new Key(self::$secret_key, self::$algorithm));
            return $decoded->data;
        } catch (Exception $e) {
            throw new Exception("Acesso não autorizado: " . $e->getMessage(), 401);
        }
    }
}
?>