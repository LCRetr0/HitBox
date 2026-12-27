<?php
require_once 'log/LogConfig.php';
require_once 'DB/conexaopostgres.php';
require_once 'Security/RateLimitDB.php';
require_once 'Model/NoticiaDestaque.php';

$categoriaSelecionada = $_GET['cat'] ?? '';

if (empty($categoriaSelecionada)) {
    header("Location: index.php");
    exit;
}

try {
    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit(10, 2);
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);
    
    $noticias = $noticiasRepo->buscarPorCategoria($categoriaSelecionada);
} catch (Exception $e) {
    applog('error', "Erro ao carregar categoria: " . $e->getMessage());
    $noticias = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HitBox | <?= htmlspecialchars($categoriaSelecionada) ?></title>
    <link rel="icon" href="Css/hit.png">
    <link rel="stylesheet" href="Css/style.css">
</head>
<body>

    <header>
        <div class="logo-container">
            <a href="index.php" style="display: flex; align-items: center; text-decoration: none; color: inherit;">
                <img src="Css/hit.png" alt="Logo HitBox">
                <h1>HitBox</h1>
            </a>
        </div>
        <nav class="menu-superior">
            <ul>
                <li><a href="index.php">Início</a></li>
            </ul>
        </nav>
    </header>

   <main style="padding: 40px 20px; max-width: 1200px; margin: 0 auto;">
        <h2 style="margin-top: 30px; margin-bottom: 30px; border-bottom: 2px solid #156815; padding-bottom: 10px;">
            Categoria: <?= htmlspecialchars($categoriaSelecionada) ?>
        </h2>

        <div class="grid-noticias" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            <?php if (!empty($noticias)): ?>
                <?php foreach ($noticias as $noticia): ?>
                    <article class="card-post" style="background: #222; padding: 15px; border-radius: 8px;">
                        <a href="ver-noticia.php?slug=<?= urlencode($noticia['link_amigavel']) ?>" style="text-decoration: none; color: inherit;">
                            <?php if (!empty($noticia['foto_capa'])): ?>
                                <img src="<?= htmlspecialchars($noticia['foto_capa']) ?>" alt="Capa" style="width: 100%; height: 180px; object-fit: cover; border-radius: 4px;" referrerpolicy="no-referrer">
                            <?php endif; ?>
                            <h3 style="margin-top: 10px; font-size: 1.2rem;"><?= htmlspecialchars($noticia['titulo']) ?></h3>
                        </a>
                        <p style="color: #aaa; font-size: 0.9rem; margin-top: 5px;"><?= htmlspecialchars($noticia['subtitulo']) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhuma notícia encontrada nesta categoria no momento.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer" style="margin-top: 50px; text-align: center; padding: 20px;"> 
        <p>&copy; 2026 HitBox. Todos os direitos reservados.</p>
    </footer>

</body>
</html>
