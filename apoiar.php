<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="Css\hit.png">
  <title>Doe para Ajudar - Hitbox</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #121212; color: #e0e0e0; min-height: 100vh; padding: 20px; display: flex; flex-direction: column; }
    header { max-width: 800px; width: 100%; margin: 0 auto 30px auto; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #2a2a2a; padding-bottom: 15px; }
    header h1 { color: #00ff66; font-size: 1.8rem; }
    header a { color: #aaa; text-decoration: none; font-size: 0.95rem; }
    header a:hover { color: #00ff66; }
    .apoio-container { max-width: 600px; width: 100%; margin: auto; background-color: #1e1e1e; border: 1px solid #333; border-radius: 8px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); text-align: center; }
    .apoio-container h2 { color: #00ff66; margin-bottom: 15px; font-size: 1.6rem; }
    .apoio-container p { color: #bbb; line-height: 1.6; margin-bottom: 25px; }
    .btn-doar { display: inline-block; background-color: #00ff66; color: #121212; padding: 14px 28px; border-radius: 4px; font-weight: bold; font-size: 1.1rem; text-decoration: none; transition: background 0.2s, transform 0.1s; }
    .btn-doar:hover { background-color: #00cc52; }
    .btn-doar:active { transform: scale(0.98); }
    .pix-box { background: #2a2a2a; padding: 15px; border-radius: 6px; margin-top: 20px; border: 1px dashed #444; }
    .pix-box p { margin-bottom: 5px; color: #fff; font-size: 0.9rem; }
    .pix-chave { color: #00ff66; font-family: monospace; font-size: 1rem; }
  </style>
</head>
<body>
  <header>
    <h1>Hitbox</h1>
    <a href="index.php">← Voltar para a Início</a>
  </header>

  <div class="apoio-container">
    <h2>Ajude a Manter o Hitbox no Ar!</h2>
    <p>O <strong>Hitbox</strong> é um portal independente focado em trazer as melhores novidades do mundo dos games, animes, cinema e tecnologia. Suas doações ajudam a cobrir custos de hospedagem, servidores e expansão do portal.</p>

  
    <a href="" target="_blank" class="btn-doar">Fazer Doação via Checkout</a>

    <div class="pix-box">
      <p>Prefere pagar via Pix direto?</p>
      <span class="pix-chave"></span>
    </div>
  </div>
</body>
</html>