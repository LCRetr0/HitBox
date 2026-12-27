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

    $id = intval($dados['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(422);
        echo json_encode(["erro" => "ID inválido para exclusão."]);
        exit;
    }

    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit();
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);

    $sucesso = $noticiasRepo->deletar($id);

    if ($sucesso) {
        http_response_code(200);
        echo json_encode(["sucesso" => true, "mensagem" => "Notícia excluída com sucesso!"]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Erro ao deletar no banco de dados."]);
    }

} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode(["erro" => "Erro interno: " . $e->getMessage()]);
}
exit;