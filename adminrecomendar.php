<?php
require_once 'log/LogConfig.php';
require_once __DIR__ . '/DB/conexaopostgres.php';
require_once __DIR__ . '/Security/RateLimitDB.php';
require_once __DIR__ . '/Model/Noticiarecomendacao.php';
require_once __DIR__ . '/Security/Auth.php';
try {

    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit();
    $auth = new AuthSeguranca($rateLimit);

    if (!$auth->verificarSessaoAdmin()) {
        header('Location: login.php');
        exit;
    }

    $recomendacoesRepo = new CadastrarRecomendacoes($pdo, $rateLimit);
    $recomendacoes = $recomendacoesRepo->buscarTodas(50);

} catch (\Exception $e) {
    $recomendacoes = [];
    applog('error', "Erro crítico no painel de recomendações: " . $e->getMessage());
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="Css\hit.png">
  <title>Gerenciar Recomendações - Hitbox</title>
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
      flex-direction: row;
      flex-wrap: wrap;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 20px;
      gap: 30px;
    }

    .card-form {
      background-color: #1e1e1e;
      border: 1px solid #333333;
      border-radius: 8px;
      padding: 30px;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }

    .card-form h2, .tabela-container h3 {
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

    .tabela-container {
      width: 100%;
      max-width: 650px;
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
  </style>
</head>
<body>

  <!-- Formulário à Esquerda -->
  <div class="card-form">
    <h2 id="form-titulo">Nova Recomendação</h2>
    <form id="formRecomendacao">
      <input type="hidden" id="recomendacao_id" name="recomendacao_id">

      <div class="form-group">
        <label for="titulo">Título do Jogo *</label>
        <input type="text" id="titulo" name="titulo" required placeholder="Ex: Cyberpunk 2077">
      </div>

      <div class="form-group">
        <label for="descricao">Descrição *</label>
        <textarea id="descricao" name="descricao" required placeholder="Breve descrição ou motivo da indicação..."></textarea>
      </div>

      <div class="form-group">
        <label for="imagem_url">URL da Imagem de Capa *</label>
        <input type="text" id="imagem_url" name="imagem_url" required placeholder="https://exemplo.com/jogo.jpg">
      </div>

      <div class="form-group">
        <label for="link_afiliado">Link de Afiliado (Compra) *</label>
        <input type="text" id="link_afiliado" name="link_afiliado" required placeholder="https://seu-link-de-afiliado.com">
      </div>

      <button type="submit" id="btn-submit" class="btn-submit">Cadastrar Recomendação</button>
      <button type="button" id="btn-cancelar" class="btn-cancelar" onclick="limparFormularioRecomendacao()">Cancelar Edição</button>
    </form>
  </div>

  <!-- Tabela à Direita -->
  <div class="tabela-container">
    <h3>Recomendações Cadastradas</h3>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($recomendacoes)): ?>
          <?php foreach ($recomendacoes as $r): ?>
            <tr>
              <td><?= $r['id'] ?></td>
              <td><?= htmlspecialchars($r['titulo']) ?></td>
              <td>
                <div class="acoes-btns">
                  <button class="btn-editar" onclick='preencherEdicaoRecomendacao(<?= json_encode($r) ?>)'>Editar</button>
                  <button class="btn-deletar" onclick="deletarRecomendacao(<?= $r['id'] ?>)">Deletar</button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" style="text-align: center; color: #777;">Nenhuma recomendação encontrada.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <script src="./Functions/Processamento_recomendacoes.js"></script>
</body>
</html>