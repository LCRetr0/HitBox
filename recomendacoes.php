<?php
require_once 'log/LogConfig.php';
require_once __DIR__ . '/DB/conexaopostgres.php';
require_once __DIR__ . '/Security/RateLimitDB.php';

header("Location: index.php", true, 302);
exit();
try {
    $pdo = ConexaoPostgres::getInstance();
    
    
    $stmt = $pdo->query("SELECT * FROM recomendacoes ORDER BY id DESC");
    $jogos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (\Exception $e) {
    header("Location: index.php", true, 302);
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="Css\hit.png">
  <title>Recomendações & Jogos — Hitbox</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #121212; color: #e0e0e0; min-height: 100vh; padding: 20px; }
    header { max-width: 1200px; margin: 0 auto 30px auto; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2a2a2a; padding-bottom: 15px; }
    header h1 { color: #00ff66; font-size: 1.8rem; }
    header a { color: #aaa; text-decoration: none; font-size: 0.95rem; }
    header a:hover { color: #00ff66; }
    main { max-width: 1200px; margin: 0 auto; }
    .intro { margin-bottom: 30px; color: #aaa; font-size: 1rem; }
    .grid-afiliados { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; }
    .card-jogo { background: #1e1e1e; border: 1px solid #333; border-radius: 8px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s; }
    .card-jogo:hover { border-color: #00ff66; transform: translateY(-3px); }
    .card-jogo img { width: 100%; height: 180px; object-fit: cover; border-radius: 4px; margin-bottom: 15px; }
    .card-jogo h3 { color: #fff; font-size: 1.2rem; margin-bottom: 8px; }
    .card-jogo p { color: #aaa; font-size: 0.9rem; margin-bottom: 20px; flex-grow: 1; }
    .btn-comprar { display: block; text-align: center; background-color: #00ff66; color: #121212; padding: 10px; border-radius: 4px; text-decoration: none; font-weight: bold; transition: background 0.2s; }
    .btn-comprar:hover { background-color: #00cc52; }
    @media (max-width: 1024px) {
    body {
        padding: 15px;
    }

    .grid-afiliados {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
    }
}


@media (max-width: 768px) {
    header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 10px;
    }

    header h1 {
        font-size: 1.5rem;
    }

    .intro {
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

   
    .grid-afiliados {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .card-jogo {
        padding: 15px;
    }

    .card-jogo img {
        height: 160px;
    }

    .card-jogo h3 {
        font-size: 1.1rem;
    }

    .btn-comprar {
        padding: 12px; 
    }
}

/* Celulares muito pequenos (até 480px) */
@media (max-width: 480px) {
    body {
        padding: 10px;
    }

    header h1 {
        font-size: 1.3rem;
    }

    .card-jogo img {
        height: 150px;
    }
}
  </style>
</head>
<body>
  <header>
    <h1>Hitbox — Recomendações de Jogos</h1>
    <a href="index.php">← Voltar para a Início</a>
  </header>

  <main>
    <p class="intro">Confira os títulos recomendados pela nossa equipe. Comprando pelos links abaixo, você apoia diretamente o crescimento do portal Hitbox!</p>

    <div class="grid-afiliados">
      <?php if (!empty($jogos)): ?>
        <?php foreach ($jogos as $jogo): ?>
          <div class="card-jogo">
            <div>
              <?php if (!empty($jogo['imagem_url'])): ?>
                <img src="<?= htmlspecialchars($jogo['imagem_url']) ?>" alt="<?= htmlspecialchars($jogo['titulo']) ?>" referrerpolicy="no-referrer">
              <?php endif; ?>
              <h3><?= htmlspecialchars($jogo['titulo']) ?></h3>
              <p><?= htmlspecialchars($jogo['descricao']) ?></p>
            </div>
            <a href="<?= htmlspecialchars($jogo['link_afiliado']) ?>" target="_blank" class="btn-comprar">Comprar com Desconto</a>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="color: #777;">Por Enquanto sem recomendações.</p>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>