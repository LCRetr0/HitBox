<?php

class CadastrarRecomendacoes {
    private PDO $pdo;
    private $rateLimit;

    public function __construct(PDO $pdo, $rateLimit) {
        $this->pdo = $pdo;
        $this->rateLimit = $rateLimit;
    }


    public function cadastrar(string $titulo, string $descricao, string $imagemUrl, string $linkAfiliado): bool {
        $this->rateLimit->verificar();

        try {
            $sql = "INSERT INTO recomendacoes (titulo, descricao, imagem_url, link_afiliado, criado_em) 
                    VALUES (:titulo, :descricao, :imagem_url, :link_afiliado, NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':titulo', $titulo);
            $stmt->bindValue(':descricao', $descricao);
            $stmt->bindValue(':imagem_url', $imagemUrl);
            $stmt->bindValue(':link_afiliado', $linkAfiliado);

            return $stmt->execute();
        } catch (\PDOException $e) {
            applog('error', "Erro ao cadastrar recomendação: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Atualiza uma recomendação existente
     */
    public function atualizar(int $id, string $titulo, string $descricao, string $imagemUrl, string $linkAfiliado): bool {
        $this->rateLimit->verificar();

        try {
            $sql = "UPDATE recomendacoes 
                    SET titulo = :titulo, 
                        descricao = :descricao, 
                        imagem_url = :imagem_url, 
                        link_afiliado = :link_afiliado 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':titulo', $titulo);
            $stmt->bindValue(':descricao', $descricao);
            $stmt->bindValue(':imagem_url', $imagemUrl);
            $stmt->bindValue(':link_afiliado', $linkAfiliado);

            return $stmt->execute();
        } catch (\PDOException $e) {
            applog('error', "Erro ao atualizar recomendação ID {$id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Deleta uma recomendação pelo ID
     */
    public function deletar(int $id): bool {
        $this->rateLimit->verificar();

        try {
            $sql = "DELETE FROM recomendacoes WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (\PDOException $e) {
            applog('error', "Erro ao deletar recomendação ID {$id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Busca todas as recomendações cadastradas
     */
    public function buscarTodas(int $limite = 50): array {
        $this->rateLimit->verificar();

        try {
            $sql = "SELECT id, titulo, descricao, imagem_url, link_afiliado, criado_em 
                    FROM recomendacoes 
                    ORDER BY id DESC 
                    LIMIT :limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            applog('error', "Erro ao buscar recomendações: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Busca uma recomendação específica pelo ID
     */
    public function buscarPorId(int $id): ?array {
        $this->rateLimit->verificar();

        try {
            $sql = "SELECT id, titulo, descricao, imagem_url, link_afiliado, criado_em 
                    FROM recomendacoes 
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return $resultado ? $resultado : null;
        } catch (\PDOException $e) {
            applog('error', "Erro ao buscar recomendação ID {$id}: " . $e->getMessage());
            return null;
        }
    }
}