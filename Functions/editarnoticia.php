<?php
if (ob_get_length()) ob_clean();
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/../log/LogConfig.php';
    require_once __DIR__ . '/../DB/conexaopostgres.php';
    require_once __DIR__ . '/../Security/RateLimitDB.php';
    require_once __DIR__ . '/../Model/NoticiaDestaque.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(["erro" => "Método não permitido"]);
        exit;
    }

    $jsonBruto = file_get_contents('php://input');
    $dados = json_decode($jsonBruto, true);

    if (!$dados) {
        http_response_code(400);
        echo json_encode(["erro" => "Dados inválidos enviados."]);
        exit;
    }

    $id           = intval($dados['id'] ?? 0);
    $titulo       = trim($dados['titulo'] ?? '');
    $subtitulo    = trim($dados['subtitulo'] ?? '');
    $conteudo     = trim($dados['conteudo'] ?? '');
    $fotoCapa     = trim($dados['foto_capa'] ?? '');
    $linkAmigavel = trim($dados['link_amigavel'] ?? '');
    $destaque     = filter_var($dados['destaque'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $categoria = trim($dados['categoria'] ?? '');

    if ($id <= 0 || empty($titulo) || empty($linkAmigavel)) {
        http_response_code(422);
        echo json_encode(["erro" => "ID, Título e Link Amigável são obrigatórios para edição."]);
        exit;
    }

    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit();
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);

    $sucesso = $noticiasRepo->editar($id, $titulo, $subtitulo, $conteudo, $fotoCapa, $linkAmigavel, $destaque, $categoria);

    if ($sucesso) {
        http_response_code(200);
        echo json_encode(["sucesso" => true, "mensagem" => "Notícia atualizada com sucesso!"]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Erro ao atualizar no banco de dados."]);
    }

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(["erro" => "Erro interno: " . $e->getMessage()]);
}
exit;