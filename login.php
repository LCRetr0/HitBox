<?php
require_once 'log/LogConfig.php';
require_once __DIR__ . '/DB/conexaopostgres.php';
require_once __DIR__ . '/Security/RateLimitDB.php';
require_once __DIR__ . '/Security/Auth.php';
require_once __DIR__ . '/Model/GerenciarAdmin.php';

$erroMensagem = '';

try {
    $rateLimit = new RateLimit(5, 10); // Máximo de 5 tentativas a cada 10 segundos
    $auth = new AuthSeguranca($rateLimit);

    if ($auth->verificarSessaoAdmin()) {
        header('Location: admin-recomendacoes.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tokenCsrf = $_POST['csrf_token'] ?? '';
        if (!$auth->validarTokenCsrf($tokenCsrf)) {
            $erroMensagem = 'Erro de validação de segurança (CSRF). Tente novamente.';
        } else {
            $usuarioInput = $_POST['usuario'] ?? '';
            $senhaInput = $_POST['senha'] ?? '';

            if ($auth->autenticarAdmin($usuarioInput, $senhaInput)) {
                header('Location: admin-recomendacoes.php');
                exit;
            } else {
                $erroMensagem = 'Usuário ou senha incorretos.';
            }
        }
    }

    $tokenCsrfGerado = $auth->gerarTokenCsrf();

} catch (\Exception $e) {
    applog('error', "Erro na página de login: " . $e->getMessage());
    $erroMensagem = 'Ocorreu um erro temporário no sistema.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="Css\hit.png">
  <title>Acesso Restrito - Hitbox</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background-color: #121212; color: #e0e0e0; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
    .login-container { background-color: #1e1e1e; border: 1px solid #333; border-radius: 8px; padding: 40px; width: 100%; max-width: 400px; box-shadow: 0 4px 20px rgba(0,0,0,0.6); }
    .login-container h2 { color: #00ff66; margin-bottom: 25px; font-size: 1.8rem; text-align: center; border-bottom: 2px solid #2a2a2a; padding-bottom: 12px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: #b0b0b0; }
    .form-group input { width: 100%; padding: 12px; background-color: #2a2a2a; border: 1px solid #444; border-radius: 4px; color: #fff; font-size: 1rem; outline: none; transition: border-color 0.2s; }
    .form-group input:focus { border-color: #00ff66; }
    .btn-entrar { width: 100%; padding: 12px; background-color: #00ff66; color: #121212; border: none; border-radius: 4px; font-weight: bold; font-size: 1.05rem; cursor: pointer; transition: background 0.2s; }
    .btn-entrar:hover { background-color: #00cc52; }
    .erro-box { background-color: rgba(255, 68, 68, 0.15); border: 1px solid #ff4444; color: #ff6666; padding: 10px; border-radius: 4px; margin-bottom: 20px; font-size: 0.9rem; text-align: center; }
    .voltar-home { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 0.9rem; }
    .voltar-home:hover { color: #00ff66; }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Hitbox — Admin</h2>
    <?php if (!empty($erroMensagem)): ?>
      <div class="erro-box"><?= htmlspecialchars($erroMensagem) ?></div>
    <?php endif; ?>
    <form action="login.php" method="POST">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($tokenCsrfGerado) ?>">
      <div class="form-group">
        <label for="usuario">Usuário Administrativo</label>
        <input type="text" id="usuario" name="usuario" required autocomplete="off" placeholder="Digite seu usuário">
      </div>
      <div class="form-group">
        <label for="senha">Senha de Acesso</label>
        <input type="password" id="senha" name="senha" required placeholder="••••••••••••">
      </div>
      <button type="submit" class="btn-entrar">Entrar no Sistema</button>
    </form>
    <a href="index.php" class="voltar-home">← Voltar para o Portal</a>
  </div>
</body>
</html>