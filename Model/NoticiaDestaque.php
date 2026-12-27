<?php

class NoticiasDestaque {
    private PDO $pdo;
    private RateLimit $rateLimit;

    public function __construct(PDO $pdo, ?RateLimit $rateLimit = null) {
        $this->pdo = $pdo;
        $this->rateLimit = $rateLimit ?? new RateLimit();
        $this->criarTabelaSeNaoExistir();
        $this->criartabelarecomendacoes();
    }

    private function criarTabelaSeNaoExistir(): void {
        $sql = "CREATE TABLE IF NOT EXISTS noticias (
                    id SERIAL PRIMARY KEY,
                    titulo VARCHAR(255) NOT NULL,
                    subtitulo TEXT,
                    conteudo TEXT, 
                    foto_capa TEXT,
                    link_amigavel VARCHAR(255) UNIQUE NOT NULL,
                    destaque BOOLEAN DEFAULT FALSE,
                    categoria TEXT,
                    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                );";
        
        try {
            $this->pdo->exec($sql);
            $this->pdo->exec("ALTER TABLE noticias ADD COLUMN IF NOT EXISTS conteudo TEXT;");
            $this->pdo->exec("ALTER TABLE noticias ADD COLUMN IF NOT EXISTS categoria TEXT;");
            applog('info', 'Tabela de notícias criada ou já existente.');
        } catch (\PDOException $e) {
            applog('error', "Erro ao criar tabela de notícias: " . $e->getMessage());
        }
    }
private function criartabelarecomendacoes(): void {
        $sql = "CREATE TABLE IF NOT EXISTS recomendacoes (
                    id SERIAL PRIMARY KEY,
                    titulo VARCHAR(255) NOT NULL,
                    descricao TEXT,
                    link_afiliado TEXT,
                    imagem TEXT,
                    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                );";
        
        try {
            $this->pdo->exec($sql);
            applog('info', 'Tabela de recomendações criada ou já existente.');
        } catch (\PDOException $e) {
            applog('error', "Erro ao criar tabela de recomendações: " . $e->getMessage());
        }
    }
    public function buscarDestaques(int $limite = 2): array {
        $this->rateLimit->verificar();

        try {
            $sql = "SELECT id, titulo, subtitulo, conteudo, foto_capa, link_amigavel AS slug, criado_em AS data_publicacao, categoria
                    FROM noticias 
                    WHERE destaque = true 
                    ORDER BY data_publicacao DESC 
                    LIMIT :limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();

            
            applog('info', 'Destaques buscados com sucesso.', ['limite' => $limite]);

            return $stmt->fetchAll();

        } catch (\PDOException $e) {
            applog('error', "Erro ao buscar notícias em destaque: " . $e->getMessage());
            return [];
        }
        
    }
public function buscarTodas(int $limite = 50): array {
        $this->rateLimit->verificar();

        try {
            $sql = "SELECT id, titulo, subtitulo, conteudo, foto_capa, link_amigavel, destaque, criado_em, categoria
            FROM noticias 
            ORDER BY id DESC
            LIMIT :limite";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();

        } catch (\PDOException $e) {
            applog('error', "Erro ao buscar todas as notícias: " . $e->getMessage());
            return [];
        }
    }
    public function cadastrar(string $titulo, string $subtitulo, string $conteudo, string $fotoCapa, string $linkAmigavel, bool $destaque, string $categoria): bool {
        $this->rateLimit->verificar();

        try {
            $sql = "INSERT INTO noticias (titulo, subtitulo, conteudo, foto_capa, link_amigavel, destaque, categoria) 
                    VALUES (:titulo, :subtitulo, :conteudo, :foto_capa, :link_amigavel, :destaque, :categoria)";

            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindValue(':titulo', $titulo);
            $stmt->bindValue(':subtitulo', $subtitulo);
            $stmt->bindValue(':conteudo', $conteudo);
            $stmt->bindValue(':foto_capa', $fotoCapa);
            $stmt->bindValue(':link_amigavel', $linkAmigavel);
            $stmt->bindValue(':destaque', $destaque, PDO::PARAM_BOOL);
            $stmt->bindValue(':categoria', $categoria);
            $stmt->execute();
            applog('info', 'Notícia cadastrada com sucesso no banco.', ['titulo' => $titulo]);
            return true;

        } catch (\PDOException $e) {
            applog('error', "Erro ao inserir notícia no banco: " . $e->getMessage());
            return false;
        }
    }
public function editar(int $id, string $titulo, string $subtitulo, string $conteudo, string $fotoCapa, string $linkAmigavel, bool $destaque, string $categoria): bool {
        $this->rateLimit->verificar();

        try {
            $sql = "UPDATE noticias 
                    SET titulo = :titulo, 
                        subtitulo = :subtitulo, 
                        conteudo = :conteudo, 
                        foto_capa = :foto_capa, 
                        link_amigavel = :link_amigavel, 
                        destaque = :destaque, 
                        categoria = :categoria 
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':titulo', $titulo);
            $stmt->bindValue(':subtitulo', $subtitulo);
            $stmt->bindValue(':conteudo', $conteudo);
            $stmt->bindValue(':foto_capa', $fotoCapa);
            $stmt->bindValue(':link_amigavel', $linkAmigavel);
            $stmt->bindValue(':destaque', $destaque, PDO::PARAM_BOOL);
            $stmt->bindValue(':categoria', $categoria);

            $stmt->execute();
            applog('info', 'Notícia atualizada com sucesso.', ['id' => $id]);
            return true;

        } catch (\PDOException $e) {
            applog('error', "Erro ao atualizar notícia ID {$id}: " . $e->getMessage());
            return false;
        }
    }

    public function deletar(int $id): bool {
        $this->rateLimit->verificar();

        try {
            $sql = "DELETE FROM noticias WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            applog('info', 'Notícia deletada com sucesso.', ['id' => $id]);
            return true;

        } catch (\PDOException $e) {
            applog('error', "Erro ao deletar notícia ID {$id}: " . $e->getMessage());
            return false;
        }
    }
    public function buscarPorSlug(string $slug): ?array {
    $this->rateLimit->verificar();

    try {
        $sql = "SELECT id, titulo, subtitulo, conteudo, foto_capa, link_amigavel, destaque, criado_em, categoria
                FROM noticias 
                WHERE link_amigavel = :slug 
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':slug', $slug);
        $stmt->execute();

        $noticia = $stmt->fetch();
        return $noticia ? $noticia : null;

    } catch (\PDOException $e) {
        applog('error', "Erro ao buscar notícia por slug: " . $e->getMessage());
        return null;
    }

}
public function buscarPorCategoria(string $categoria) : ?array{
 $this->rateLimit->verificar();
try {
        $sql = "SELECT id, titulo, subtitulo, conteudo, foto_capa, link_amigavel, categoria, criado_em 
                FROM noticias 
                WHERE LOWER(categoria) = LOWER(:categoria) 
                ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':categoria', $categoria);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (\PDOException $e) {
        applog('error', "Erro ao buscar notícias por categoria: " . $e->getMessage());
        return [];
    }
}}
