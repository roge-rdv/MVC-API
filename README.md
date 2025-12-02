# API RESTful com MVC Customizado e JWT

Projeto de API REST desenvolvido com arquitetura MVC customizada, autenticação JWT e padrões de design.

## 📁 Estrutura do Projeto

```
/ (Raiz do Projeto)
├── vendor/                     # [Gerado pelo Composer] Bibliotecas
├── composer.json               # Definição de dependências
├── .htaccess                   # Redirecionamento de rotas
├── database.sql                # Banco de dados
│
├── generic/                    # [CORE] Framework MVC Customizado
│   ├── Autoload.php            # Carregamento automático
│   ├── MysqlSingleton.php      # Conexão BD (PDO)
│   ├── MysqlFactory.php        # Factory BD
│   ├── Acao.php                # Execução de métodos + Verificação JWT
│   ├── Controller.php          # Gerenciador de requisições e JSON
│   ├── Rotas.php               # Definição de Endpoints
│   ├── Endpoint.php            # Estrutura de dados de um endpoint
│   ├── Retorno.php             # Padronização de resposta JSON
│   └── JWTAuth.php             # Gerenciador de Tokens
│
├── dao/                        # [DATA ACCESS]
│   ├── IIdeiaDAO.php           # Interface
│   └── mysql/
│       ├── IdeiaDAO.php        # Queries de Ideias
│       └── UsuarioDAO.php      # Queries de Usuários
│
├── service/                    # [BUSINESS LOGIC]
│   ├── IdeiaService.php        # Lógica de negócio de Ideias
│   └── AuthService.php         # Lógica de autenticação
│
├── controller/                 # [CONTROLLERS]
│   ├── Ideia.php               # Endpoints de Ideias
│   └── Auth.php                # Endpoints de Autenticação
│
└── public/
    └── index.php               # Ponto de entrada (API Gateway)
```

## 🚀 Instalação

### 1. Instalar dependências do Composer

```bash
composer install
```

### 2. Configurar banco de dados

Edite `generic/MysqlSingleton.php` com suas credenciais:

```php
private const HOST = 'localhost';
private const DBNAME = 'mvc_api';
private const USER = 'root';
private const PASS = '';
```

### 3. Importar banco de dados

```bash
mysql -u root -p < database.sql
```

### 4. Configurar Apache

- Certifique-se de que o `mod_rewrite` está habilitado
- Configure o DocumentRoot para apontar para a pasta `public/`

## 📚 Endpoints da API

### Autenticação

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "senha": "123456"
}
```

**Resposta:**
```json
{
  "sucesso": true,
  "mensagem": "Login realizado com sucesso",
  "dados": {
    "usuario": {
      "id": 1,
      "nome": "Administrador",
      "email": "admin@example.com"
    },
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}
```

#### Registro
```http
POST /api/auth/registro
Content-Type: application/json

{
  "nome": "João Silva",
  "email": "joao@example.com",
  "senha": "senha123"
}
```

#### Verificar Token
```http
GET /api/auth/verificar
Authorization: Bearer {token}
```

### Ideias (Requer Autenticação)

#### Listar Ideias
```http
GET /api/ideias
Authorization: Bearer {token}
```

#### Obter Ideia Específica
```http
GET /api/ideias/{id}
Authorization: Bearer {token}
```

#### Criar Ideia
```http
POST /api/ideias
Authorization: Bearer {token}
Content-Type: application/json

{
  "titulo": "Minha nova ideia",
  "descricao": "Descrição detalhada",
  "status": "pendente"
}
```

#### Atualizar Ideia
```http
PUT /api/ideias/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "titulo": "Título atualizado",
  "descricao": "Nova descrição",
  "status": "em_andamento"
}
```

#### Excluir Ideia
```http
DELETE /api/ideias/{id}
Authorization: Bearer {token}
```

## 🔐 Autenticação JWT

Todas as rotas protegidas requerem o header:

```
Authorization: Bearer {token}
```

O token é gerado no login e tem validade de 1 hora.

## 📦 Padrões de Resposta

### Sucesso
```json
{
  "sucesso": true,
  "mensagem": "Operação realizada com sucesso",
  "dados": { ... },
  "timestamp": "2025-12-02 10:30:00"
}
```

### Erro
```json
{
  "sucesso": false,
  "mensagem": "Descrição do erro",
  "timestamp": "2025-12-02 10:30:00"
}
```

### Erro de Validação
```json
{
  "sucesso": false,
  "mensagem": "Erro de validação",
  "detalhes": [
    "O campo 'titulo' é obrigatório"
  ],
  "timestamp": "2025-12-02 10:30:00"
}
```

## 🛠️ Tecnologias

- **PHP 7.4+**
- **MySQL/MariaDB**
- **PDO** (PHP Data Objects)
- **Firebase JWT** (Autenticação)
- **Apache** (Servidor Web)

## 📝 Adicionando Novos Endpoints

### 1. Definir a rota em `generic/Rotas.php`

```php
self::$rotas[] = new Endpoint('GET', '/api/exemplo', 'Exemplo', 'listar', true);
```

### 2. Criar o Controller em `controller/Exemplo.php`

```php
class Exemplo extends Controller
{
    public function listar()
    {
        return Retorno::sucesso(['dados' => 'exemplo']);
    }
}
```

### 3. Criar o Service em `service/ExemploService.php` (opcional)

```php
class ExemploService
{
    public function processar()
    {
        // Lógica de negócio
    }
}
```

### 4. Criar o DAO em `dao/mysql/ExemploDAO.php` (se precisar de BD)

```php
class ExemploDAO
{
    private $conexao;
    
    public function __construct()
    {
        $this->conexao = MysqlSingleton::getInstancia()->getConexao();
    }
}
```

## 🔒 Segurança

- ⚠️ **IMPORTANTE**: Altere a chave secreta em `generic/JWTAuth.php`
- Use HTTPS em produção
- Configure o CORS adequadamente
- Valide sempre os dados de entrada
- Use prepared statements (já implementado)

## 📄 Licença

Projeto educacional - Livre para uso e modificação.

## 👨‍💻 Desenvolvimento

Para testar a API, recomendo usar:
- **Postman** ou **Insomnia** (clientes REST)
- **curl** (linha de comando)
- **Thunder Client** (extensão VS Code)

### Exemplo com curl:

```bash
# Login
curl -X POST http://localhost/MVC/public/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","senha":"123456"}'

# Listar ideias (substitua {TOKEN})
curl -X GET http://localhost/MVC/public/api/ideias \
  -H "Authorization: Bearer {TOKEN}"
```

## 🐛 Debug

Para habilitar mensagens de erro detalhadas, adicione no início do `public/index.php`:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

**Remova em produção!**
