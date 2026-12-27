<?php

require_once __DIR__ . '/../DB/ConexaoPostgres.php';
require_once __DIR__ . '/../Security/RateLimitDB.php';
require_once __DIR__ . '/../Model/NoticiaDestaque.php'; 

class TrazerNoticia {

    private PDO $pdo;
    private RateLimit $rateLimit;
    private NoticiasDestaque $noticiasDestaques;

    public function __construct(PDO $pdo, ?RateLimit $rateLimit = null) {
        $this->pdo = $pdo;
        $this->rateLimit = $rateLimit ?? new RateLimit();
        $this->noticiasDestaques = new NoticiasDestaque($pdo, $this->rateLimit);
    }

    
    public function buscarNoticiaPorIdentificador($identificador): ?array {
        $this->rateLimit->verificar();

        try {
            // Verifica se é numérico (ID) ou string (Slug)
            if (is_numeric($identificador)) {
                $sql = "SELECT id, titulo, subtitulo, conteudo, foto_capa, link_amigavel AS slug, criado_em AS data_publicacao 
                        FROM noticias 
                        WHERE id = :id LIMIT 1";
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindValue(':id', $identificador, PDO::PARAM_INT);
            } else {
                $sql = "SELECT id, titulo, subtitulo, conteudo, foto_capa, link_amigavel AS slug, criado_em AS data_publicacao 
                        FROM noticias 
                        WHERE link_amigavel = :slug LIMIT 1";
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindValue(':slug', $identificador, PDO::PARAM_STR);
            }

            $stmt->execute();
            $noticia = $stmt->fetch(PDO::FETCH_ASSOC);

            return $noticia ? $noticia : null;

        } catch (\PDOException $e) {
            applog('error', "Erro ao buscar notícia: " . $e->getMessage());
            return null;
        }
    }
}