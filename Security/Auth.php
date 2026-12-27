<?php
require_once __DIR__ . '/../DB/conexaopostgres.php';
require_once __DIR__ . '/RateLimitDB.php';

class AuthSeguranca {
    private PDO $pdo;
    private ?RateLimit $rateLimit;

    public function __construct(?RateLimit $rateLimit = null) {
        $this->pdo = ConexaoPostgres::getInstance();
        $this->rateLimit = $rateLimit;
        
       
        $this->criarTabelaAdmin();

        // Configuração de Sessão Segura contra Hijacking e XSS
        if (session_status() === PHP_SESSION_NONE) {
            $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? 0) == 443;
            
            session_set_cookie_params([
                'lifetime' => 5, 
                'path'     => '/',
                'domain'   => '',
                'secure'   => $isSecure,   
                'httponly' => true,     
                'samesite' => 'Strict'  
            ]);
            
            session_start();
        }
    }

     private function criarTabelaAdmin(): void {
        $sql = "CREATE TABLE IF NOT EXISTS administradores (
            id SERIAL PRIMARY KEY,
            usuario VARCHAR(100) UNIQUE NOT NULL,
            senha_hash VARCHAR(255) NOT NULL,
            nivel_acesso VARCHAR(50) DEFAULT 'admin',
            ultimo_login TIMESTAMP,
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );";
        
        try {
            $this->pdo->exec($sql);
            if (function_exists('applog')) {
                applog('info', 'Tabela de administradores verificada/criada com sucesso.');
            }
        } catch (\PDOException $e) {
            if (function_exists('applog')) {
                applog('error', "Erro ao criar tabela de administradores: " . $e->getMessage());
            }
        }
    }

    /**
     * 🔐 Política de Senhas Fortes:
     * Mínimo de 8 caracteres, com pelo menos uma letra maiúscula, uma minúscula, um número e um caractere especial.
     */
    public function validarPoliticaSenha(string $senha): bool {
        if (strlen($senha) < 8) return false;
        if (!preg_match('/[A-Z]/', $senha)) return false;
        if (!preg_match('/[a-z]/', $senha)) return false;
        if (!preg_match('/[0-9]/', $senha)) return false;
        if (!preg_match('/[\W_]/', $senha)) return false;
        return true;
    }

    /**
     * 🔑 Autenticação de Administrador (Prepared Statements, Hashing Robusto, Rate Limit)
     */
 public function autenticarAdmin(string $usuario, string $senha): bool {
        if ($this->rateLimit) {
            $this->rateLimit->verificar();
        }

        $usuario = trim($usuario);

        try {
            $sql = "SELECT id, usuario, senha_hash, nivel_acesso FROM administradores WHERE usuario = :usuario LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($senha, $admin['senha_hash'])) {
                session_regenerate_id(true);

                $_SESSION['admin_logado'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_usuario'] = $admin['usuario'];
                $_SESSION['admin_nivel'] = $admin['nivel_acesso'];
                $_SESSION['ip_cliente'] = $_SERVER['REMOTE_ADDR'] ?? 'desconhecido';
                $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'desconhecido';
                

                $_SESSION['ultimo_acesso'] = time();

                $updateSql = "UPDATE administradores SET ultimo_login = NOW() WHERE id = :id";
                $updateStmt = $this->pdo->prepare($updateSql);
                $updateStmt->bindValue(':id', $admin['id'], PDO::PARAM_INT);
                $updateStmt->execute();

                if (function_exists('applog')) {
                    applog('info', "Login administrativo bem-sucedido para o usuário: {$usuario}");
                }
                return true;
            }

            if (function_exists('applog')) {
                applog('warning', "Tentativa de login falha para o usuário: {$usuario}");
            }
            return false;

        } catch (\PDOException $e) {
            if (function_exists('applog')) {
                applog('error', "Erro crítico no banco de dados durante autenticação: " . $e->getMessage());
            }
            return false;
        }
    }

public function verificarSessaoAdmin(): bool {
        if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
            return false;
        }

        // Validação de IP contra Session Hijacking
        if (isset($_SESSION['ip_cliente']) && $_SESSION['ip_cliente'] !== ($_SERVER['REMOTE_ADDR'] ?? '')) {
            $this->destruirSessao();
            return false;
        }

        // ⏱️ CONTROLE DE INATIVIDADE (5 minutos = 300 segundos)
        $tempoLimite = 300; 

        if (isset($_SESSION['ultimo_acesso'])) {
            $tempoInativo = time() - $_SESSION['ultimo_acesso'];

            if ($tempoInativo > $tempoLimite) {
               
                $this->destruirSessao();
                if (function_exists('applog')) {
                    applog('warning', "Sessão encerrada por inatividade (mais de 5 minutos sem ação).");
                }
                return false;
            }
        }

        $_SESSION['ultimo_acesso'] = time();
        return true;
    }

    public function destruirSessao(): void {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public function gerarTokenCsrf(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public function validarTokenCsrf(?string $token): bool {
        if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            return false;
        }
        return true;
    }

    public function higienizar(string $dado): string {
        return htmlspecialchars(trim($dado), ENT_QUOTES, 'UTF-8');
    }
}