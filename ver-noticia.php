<?php
require_once 'log/LogConfig.php';
require_once 'DB/conexaopostgres.php';
require_once 'Security/RateLimitDB.php';
require_once 'Model/NoticiaDestaque.php';

$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header("Location: index.php");
    exit;
}

try {
    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit(10, 2);
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);
    
    $noticia = $noticiasRepo->buscarPorSlug($slug);

    if (!$noticia) {
        http_response_code(404);
        $erroMensagem = "Notícia não encontrada.";
    }
} catch (Exception $e) {
    applog('error', "Erro ao carregar VerNoticia: " . $e->getMessage());
    $erroMensagem = "Erro ao carregar a notícia.";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($noticia) ? htmlspecialchars($noticia['titulo']) : 'Notícia - HitBox' ?></title>
    <link rel="icon" href="Css/hit.jpg">
    <link rel="stylesheet" href="Css\Ver-noticia.css">
</head>
<body>

    <?php if (isset($noticia) && $noticia): ?>
       
        <header class="noticia-topo" style="background-image: linear-gradient(to right, rgba(27, 27, 27, 0.95) 40%, rgba(27, 27, 27, 0.4)), url('<?= htmlspecialchars($noticia['foto_capa']) ?>');">
            <div class="topo-conteudo">
                <span class="data-publicacao">Publicado em: <?= date('d/m/Y H:i', strtotime($noticia['criado_em'])) ?></span>
                <h1><?= htmlspecialchars($noticia['titulo']) ?></h1>
                <?php if (!empty($noticia['subtitulo'])): ?>
                    <p class="subtitulo"><?= htmlspecialchars($noticia['subtitulo']) ?></p>
                <?php endif; ?>
            </div>
        </header>

        <main class="noticia-corpo">
            <div class="conteudo-texto">
                <?= nl2br(htmlspecialchars($noticia['conteudo'] ?? '')) ?>
            </div>

            <div class="rodape-artigo">
                <a href="index.php" class="btn-voltar">&larr; Voltar para a Página Inicial</a>
            </div>
        </main>
    <?php else: ?>
        <div class="erro-container">
            <h2><?= $erroMensagem ?? 'Notícia não encontrada.' ?></h2>
            <a href="index.php" class="btn-voltar">&larr; Voltar para a Página Inicial</a>
        </div>
    <?php endif; ?>

</body>
</html>