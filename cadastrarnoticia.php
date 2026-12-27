<?php

require_once 'log/LogConfig.php';
require_once __DIR__ . '/DB/conexaopostgres.php';
require_once __DIR__ . '/Security/RateLimitDB.php';
require_once __DIR__ . '/Model/NoticiaDestaque.php';
require_once __DIR__ . '/Security/Auth.php';
try {

    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit();
    $auth = new AuthSeguranca($rateLimit);

    if (!$auth->verificarSessaoAdmin()) {
        header('Location: login.php');
        exit;
    }

    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);
    $noticias = $noticiasRepo->buscarTodas(50);
    
} catch (\Exception $e) {
    $noticias = [];
    applog('error', "Erro ao carregar painel de notícias: " . $e->getMessage());
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="Css\hit.jpg">
  <title>Cadastrar Notícia - Hitbox</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #121212;
      color: #e0e0e0;
      display: flex;
      flex-direction: row;          /* Lado a lado (Form à esquerda, Tabela à direita) */
      flex-wrap: wrap;              /* Quebra linha em telas menores */
      justify-content: center;      /* Centraliza o conjunto na tela */
      align-items: flex-start;      /* Alinha ambos perfeitamente pelo topo */
      min-height: 100vh;
      padding: 20px;
      gap: 30px;                    /* Espaço entre o formulário e a tabela */
    }

    .card-form {
      background-color: #1e1e1e;
      border: 1px solid #333333;
      border-radius: 8px;
      padding: 30px;
      width: 100%;
      max-width: 600px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }

    .card-form h2, .card-form h3 {
      color: #00ff66;
      margin-bottom: 20px;
      font-size: 1.5rem;
      border-bottom: 2px solid #2a2a2a;
      padding-bottom: 10px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-size: 0.9rem;
      color: #b0b0b0;
    }

    .form-group input[type="text"],
    .form-group textarea {
      width: 100%;
      padding: 10px 12px;
      background-color: #2a2a2a;
      border: 1px solid #444444;
      border-radius: 4px;
      color: #ffffff;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.2s ease;
    }

    .form-group input[type="text"]:focus,
    .form-group textarea:focus {
      border-color: #00ff66;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
    }

    .checkbox-group input[type="checkbox"] {
      width: 18px;
      height: 18px;
      accent-color: #00ff66;
      cursor: pointer;
    }

    .btn-submit {
      width: 100%;
      padding: 12px;
      background-color: #00ff66;
      color: #121212;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.2s ease, transform 0.1s ease;
    }

    .btn-submit:hover {
      background-color: #00cc52;
    }

    .btn-submit:active {
      transform: scale(0.98);
    }

    .btn-cancelar {
      width: 100%;
      padding: 10px;
      background-color: #444444;
      color: #ffffff;
      border: none;
      border-radius: 4px;
      font-weight: bold;
      font-size: 0.9rem;
      cursor: pointer;
      margin-top: 10px;
      display: none;
    }

    .btn-cancelar:hover {
      background-color: #555555;
    }

    /* Tabela de Listagem */
    .tabela-container {
      width: 100%;
      max-width: 600px;
      background-color: #1e1e1e;
      border: 1px solid #333333;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 10px;
      text-align: left;
      border-bottom: 1px solid #2a2a2a;
      font-size: 0.9rem;
    }

    th {
      color: #00ff66;
    }

    .acoes-btns {
      display: flex;
      gap: 8px;
    }

    .btn-editar {
      background-color: #ffaa00;
      color: #121212;
      border: none;
      padding: 6px 10px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
      font-size: 0.8rem;
    }

    .btn-deletar {
      background-color: #ff4444;
      color: #ffffff;
      border: none;
      padding: 6px 10px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
      font-size: 0.8rem;
    }

    .form-group select {
      width: 100%;
      padding: 10px 12px;
      background-color: #2a2a2a;
      border: 1px solid #444444;
      border-radius: 4px;
      color: #ffffff;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.2s ease;
      cursor: pointer;
    }

    .form-group select:focus {
      border-color: #00ff66;
    }

    .form-group select option {
      background-color: #2a2a2a;
      color: #ffffff;
      padding: 10px;
    }
  </style>
</head>
<body>

  <div class="card-form">
    <h2 id="form-titulo">Nova Notícia</h2>
    <form id="formNoticia">
      <input type="hidden" id="noticia_id" name="noticia_id">

      <div class="form-group">
        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo" required placeholder="Digite o título da notícia">
      </div>

      <div class="form-group">
        <label for="subtitulo">Subtítulo</label>
        <textarea id="subtitulo" name="subtitulo" placeholder="Breve resumo da notícia..."></textarea>
      </div>
      <div class="form-group">
     <label for="conteudo">Conteúdo Completo (Descrição) *</label>
     <textarea id="conteudo" name="conteudo" required placeholder="Escreva a notícia completa aqui..." style="min-height: 150px;"></textarea>
      </div>
      <div class="form-group">
        <label for="foto_capa">URL da Foto de Capa</label>
        <input type="text" id="foto_capa" name="foto_capa" placeholder="https://exemplo.com/imagem.jpg">
      </div>

      <div class="form-group">
        <label for="link_amigavel">Link Amigável (Slug) *</label>
        <input type="text" id="link_amigavel" name="link_amigavel" required placeholder="ex: titulo-da-noticia">
      </div>
     <div class="form-group">
  <label for="categoria">Categoria *</label>
  <select id="categoria" name="categoria" required>
    <option value="" disabled selected>Selecione a categoria...</option>
    <option value="Index">Index (Apenas na Página Inicial)</option>
    <option value="Consoles">Consoles</option>
    <option value="CinemaeTv">Cinema & TV</option>
    <option value="Anime">Anime</option>
    <option value="Tech">Tech</option>
    <option value="E-sports">E-sports</option>
  </select>
</div>

      <div class="form-group checkbox-group">
        <input type="checkbox" id="destaque" name="destaque">
        <label for="destaque" style="margin-bottom:0;">Notícia em Destaque?</label>
      </div>

      <button type="submit" id="btn-submit" class="btn-submit">Cadastrar Notícia</button>
      <button type="button" id="btn-cancelar" class="btn-cancelar" onclick="limparFormulario()">Cancelar Edição</button>
    </form>
  </div>

  <!-- Bloco com a tabela para listar, editar e deletar -->
  <div class="tabela-container">
    <h3>Notícias Cadastradas</h3>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($noticias)): ?>
          <?php foreach ($noticias as $n): ?>
            <tr>
              <td><?= $n['id'] ?></td>
              <td><?= htmlspecialchars($n['titulo']) ?></td>
              <td>
                <div class="acoes-btns">
                  <button class="btn-editar" onclick='preencherEdicao(<?= json_encode($n) ?>)'>Editar</button>
                  <button class="btn-deletar" onclick="deletarNoticia(<?= $n['id'] ?>)">Deletar</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" style="text-align: center; color: #777;">Nenhuma notícia encontrada.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script  src="./Functions/Processamento_dados.js"></script>

</body>
</html>