<?php
require_once 'log/LogConfig.php';
require_once __DIR__ . '/DB/conexaopostgres.php';
require_once __DIR__ . '/Security/RateLimitDB.php';
require_once __DIR__ . '/Model/NoticiaDestaque.php';

try {
    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit();
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);
    $noticias = $noticiasRepo->buscarTodas(100); 
} catch (\Exception $e) {
    $noticias = [];
    applog('error', "Erro ao carregar todas as notícias: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="Css\hit.png">
  <title>Todas as Notícias - Hitbox</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
   html, body {
      overflow-y: scroll; /* Mantém a rolagem ativa */
      scrollbar-width: none; /* Firefox */
      -ms-overflow-style: none; /* Internet Explorer e Edge antigo */
    }
    html::-webkit-scrollbar, body::-webkit-scrollbar {
      display: none; /* Chrome, Safari e Opera */
    }
    body { background-color: #121212; color: #e0e0e0; min-height: 100vh; padding: 20px; }
    header { max-width: 1200px; margin: 0 auto 30px auto; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2a2a2a; padding-bottom: 15px; }
    header h1 { color: #00ff66; font-size: 1.8rem; }
    header a { color: #aaa; text-decoration: none; font-size: 0.95rem; }
    header a:hover { color: #00ff66; }
    main { max-width: 1200px; margin: 0 auto; }
    .grid-noticias { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
    .card-post { background: #1e1e1e; border: 1px solid #333; border-radius: 8px; padding: 15px; transition: transform 0.2s; }
    .card-post:hover { transform: translateY(-3px); border-color: #00ff66; }
    .card-post img { width: 100%; height: 160px; object-fit: cover; border-radius: 4px; }
    .card-post h3 { color: #ffffff; font-size: 1.1rem; margin-top: 10px; }
    .card-post a { text-decoration: none; color: inherit; }
    .card-post p { color: #aaa; font-size: 0.85rem; margin-top: 5px; }


    /* Ajustes de Responsividade (Telas menores) */
   @media (max-width: 768px) {
      body { padding: 10px; }
      header { flex-direction: column; gap: 10px; text-align: center; }
      header h1 { font-size: 1.5rem; }
      .grid-noticias { grid-template-columns: repeat(auto-fill, minmax(100%, 1fr)); gap: 15px; }
    }
  </style>
</head>
<body>
  <header>
    <h1>Hitbox — Todas as Notícias</h1>
    <a href="index.php">← Voltar para a Início</a>
  </header>

  <main>
    <div class="grid-noticias">
      <?php if (!empty($noticias)): ?>
        <?php foreach ($noticias as $noticia): ?>
          <article class="card-post">
            <a href="ver-noticia.php?slug=<?= htmlspecialchars($noticia['link_amigavel'] ?? '') ?>">
              <?php if (!empty($noticia['foto_capa'])): ?>
                <img src="<?= htmlspecialchars($noticia['foto_capa']) ?>" alt="Capa" referrerpolicy="no-referrer">
              <?php endif; ?>
              <h3><?= htmlspecialchars($noticia['titulo']) ?></h3>
            </a>
            <p><?= htmlspecialchars($noticia['subtitulo']) ?></p>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="color: #777;">Nenhuma notícia cadastrada no momento.</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>