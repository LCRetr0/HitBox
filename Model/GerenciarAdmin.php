<?php
class GerenciarAdmin {
    private PDO $pdo;
    private AuthSeguranca $authSeguranca;

    public function __construct(PDO $pdo, AuthSeguranca $authSeguranca) {
        $this->pdo = $pdo;
        $this->authSeguranca = $authSeguranca;
    }

    public function cadastrarAdmin(string $usuario, string $senhaPura, string $nivel = 'superadmin'): array {
        $usuario = trim($usuario);

        // Valida se a senha atende aos requisitos rigorosos
        if (!$this->authSeguranca->validarPoliticaSenha($senhaPura)) {
            return [
                "sucesso" => false, 
                "mensagem" => "A senha deve ter no mínimo 8 caracteres e conter letras maiúsculas, minúsculas, números e símbolos."
            ];
        }

        try {
            $senhaHash = password_hash($senhaPura, PASSWORD_ARGON2ID);

            $sql = "INSERT INTO administradores (usuario, senha_hash, nivel_acesso) VALUES (:usuario, :senha_hash, :nivel)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->bindValue(':senha_hash', $senhaHash, PDO::PARAM_STR);
            $stmt->bindValue(':nivel', $nivel, PDO::PARAM_STR);
            $stmt->execute();

            return ["sucesso" => true, "mensagem" => "Administrador cadastrado com sucesso!"];
        } catch (\PDOException $e) {
          
            if (strpos($e->getMessage(), 'administradores_usuario_key') !== false || $e->getCode() == '23505') {
                return $this->atualizarSenha($usuario, $senhaPura);
            }
            return ["sucesso" => false, "mensagem" => "Erro ao cadastrar: " . $e->getMessage()];
        }
    }

    public function atualizarSenha(string $usuario, string $novaSenhaPura): array {
        $usuario = trim($usuario);

        if (!$this->authSeguranca->validarPoliticaSenha($novaSenhaPura)) {
            return ["sucesso" => false, "mensagem" => "A nova senha não atende aos requisitos de política forte."];
        }

        try {
            $novoHash = password_hash($novaSenhaPura, PASSWORD_ARGON2ID);
            $sql = "UPDATE administradores SET senha_hash = :senha_hash WHERE usuario = :usuario";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':senha_hash', $novoHash, PDO::PARAM_STR);
            $stmt->bindValue(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->execute();

            return ["sucesso" => true, "mensagem" => "Senha atualizada com sucesso para o usuário existente!"];
        } catch (\PDOException $e) {
            return ["sucesso" => false, "mensagem" => "Erro ao atualizar senha."];
        }
    }
}