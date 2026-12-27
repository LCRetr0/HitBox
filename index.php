<?php
require_once 'vendor/autoload.php';
// Inicializa o sistema e dependências
require_once 'log/LogConfig.php';
require_once 'DB/conexaopostgres.php';
require_once 'Security/RateLimitDB.php';
require_once 'Model/NoticiaDestaque.php';
try {

    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit(5, 2);
    
    // Instancia o repositório de notícias
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);
    
    // Busca as 3 notícias (1 principal + 2 para o carrossel
    $noticias = $noticiasRepo->buscarDestaques(15);
    $noticiaPrincipal = $noticias[0] ?? null;

} catch (Exception $e) {
    error_log("Erro na página index: " . $e->getMessage());
    $noticias = [];
    $noticiaPrincipal = null;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HitBox | Seu Mundo de Games, Consoles, Animes e E-sports</title>
    <meta name="description" content="Fique por dentro das últimas notícias sobre games, consoles, cinema, TV, animes, tech e e-sports no HitBox. O seu portal completo do mundo geek!">
    <meta name="keywords" content="games, notícias de jogos, consoles, animes, tech, e-sports, cinema, hitbox">
    <link rel="canonical" href="https://www.Hitbox.blog/">
    <link rel="icon" href="Css\hit.png">
    <link rel="stylesheet" href="Css\style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">

    <meta property="og:type" content="website">
    <meta property="og:title" content="HitBox | Seu Mundo de Games">
    <meta property="og:description" content="Fique por dentro das últimas notícias sobre games, consoles, animes, tech e e-sports.">
    <meta property="og:image" content="https://www.Hitbox.blog/Css/hit.png">
    <meta property="og:url" content="https://www.Hitbox.blog">
    <meta property="og:locale" content="pt_BR">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="HitBox | Seu Mundo de Games">
    <meta name="twitter:description" content="Fique por dentro das últimas notícias sobre games, consoles, animes, tech e e-sports.">
    <meta name="twitter:image" content="https://www.Hitbox.blog/Css/hit.png">


    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "HitBox",
      "url": "https://www.hitbox.blog/",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://www.hitbox.blog/noticias.php?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>

    <?php if ($noticiaPrincipal): ?>
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "NewsArticle",
      "headline": <?php echo json_encode($noticiaPrincipal['titulo']); ?>,
      "description": <?php echo json_encode($noticiaPrincipal['subtitulo']); ?>,
      <?php if (!empty($noticiaPrincipal['foto_capa'])): ?>
      "image": [
        <?php echo json_encode($noticiaPrincipal['foto_capa']); ?>
      ],
      <?php endif; ?>
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "https://www.Hitbox.blog/ver-noticia.php?slug=<?php echo urlencode($noticiaPrincipal['slug']); ?>"
      },
      "publisher": {
        "@type": "Organization",
        "name": "HitBox",
        "logo": {
          "@type": "ImageObject",
          "url": "https://www.Hitbox.blog/Css/hit.png"
        }
      }
    }
    </script>
    <?php endif; ?>
</head>

<body>
    <header>
   <div class="logo-container">
    <img src="Css/hit.png" alt="Logo HitBox">
    <h1>HitBox</h1>
     </div>
    <nav class="menu-superior">
    <ul>
      <li><a href="noticias.php">Nóticias</a></li>
      <li><a href="apoiar.php">Doe Para Ajudar</a></li>
    </ul>
  </nav>
<button class="menu_lateral" id="btnSidebarToggle" type="button" title="Abrir Menu">
    <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
        <line x1="6" y1="8" x2="26" y2="8" />
        <line x1="6" y1="16" x2="26" y2="16" />
        <line x1="6" y1="24" x2="26" y2="24" />
    </svg>
</button>
</header>

<aside class="containerlateral" id="sidebar">
        <div class="cabecalholateral">
            <img src="Css\hit.png" alt="HitBox" height="30">
            <button id="btnCloseSidebar" style="background:none; border:none; color:#fff; cursor:pointer; font-size:20px;">&times;</button>
        </div>
        <nav class="cabecalholateralprincipal">
            <ul class="sidebar-section home">
                <li><a href="categoria.php?cat=Consoles"><span>Consoles</span></a></li>
                <li><a href="categoria.php?cat=CinemaeTv"><span>Cinema & TV</span></a></li>
                <li><a href="categoria.php?cat=Anime"><span>Anime</span></a></li>
                <li><a href="categoria.php?cat=Tech"><span>Tech</span></a></li>
                <li><a href="categoria.php?cat=E-sports"><span>E-sports</span></a></li>
            </ul>
        </nav>
    </aside>

<main>
<div class="destaque">
    <div class="destaque-midia">
        <?php if ($noticiaPrincipal && !empty($noticiaPrincipal['foto_capa'])): ?>
            <a href="ver-noticia.php?slug=<?php echo htmlspecialchars($noticiaPrincipal['slug']); ?>">
               <img src="<?php echo htmlspecialchars($noticiaPrincipal['foto_capa']); ?>" alt="Capa Principal" referrerpolicy="no-referrer">
            </a>
            <?php applog('info', "DestaqueCarregada"); ?>
        <?php endif; ?>
    </div>
    <div class="destaque-texto">
        <?php if ($noticiaPrincipal): ?>
            <h2>
                <a href="ver-noticia.php?slug=<?php echo htmlspecialchars($noticiaPrincipal['slug']); ?>" style="color: inherit; text-decoration: none;">
                    <?php echo htmlspecialchars($noticiaPrincipal['titulo']); ?>
                </a>
            </h2>
            <p><?php echo htmlspecialchars($noticiaPrincipal['subtitulo']); ?></p>
            <?php applog('info', "NoticiaCarregada"); ?>
        <?php else: ?>
            <h2>Nenhum destaque no momento</h2>
            <p>Volte mais tarde para conferir as novidades.</p>
        <?php endif; ?>
    </div>
</div>
   
<section class="Principal-container">
    <button class="btn-carrossel prev" id="btnPrev">&lang;</button>
    <div class="Principal" id="trilhoNoticias">
        <?php if (!empty($noticias)): ?>
            <?php foreach ($noticias as $noticia): ?>
                <article class="card-post">
                    <a href="ver-noticia.php?slug=<?php echo htmlspecialchars($noticia['slug']); ?>">
                        <?php if (!empty($noticia['foto_capa'])): ?>
                           <img src="<?php echo htmlspecialchars($noticia['foto_capa']); ?>" alt="Capa da Notícia" referrerpolicy="no-referrer">
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($noticia['titulo']); ?></h3>
                    </a>
                    <p><?php echo htmlspecialchars($noticia['subtitulo']); ?></p>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhuma notícia em destaque no momento.</p>
        <?php endif; ?>
    </div>
    <button class="btn-carrossel next" id="btnNext">&rang;</button>
</section>

</div>
</main>

<footer class="footer"> 
    <p>&copy; 2026 HitBox. Todos os direitos reservados.</p>
</footer>

<!-- O JavaScprit da página-->
<script src="./Functions/index.js"> </script>
</body>
</html>