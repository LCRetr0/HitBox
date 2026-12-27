<?php
if (ob_get_length()) ob_clean();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../log/LogConfig.php';
require_once __DIR__ . '/../DB/conexaopostgres.php';
require_once __DIR__ . '/../Security/RateLimitDB.php';
require_once __DIR__ . '/../Model/NoticiaDestaque.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["erro" => "Método não permitido"]);
    applog('error', "Método não permitido: " . $_SERVER['REQUEST_METHOD']);
    exit;
}

try {
    applog('info', "Recebendo requisição de cadastro de notícia...");

    $jsonBruto = file_get_contents('php://input');
    $dados = json_decode($jsonBruto, true);

    if (!$dados) {
        applog('error', "Tentativa de cadastro com JSON inválido.");
        http_response_code(400);
        echo json_encode(["erro" => "Dados inválidos enviados."]);
        exit;
    }


    $titulo       = trim($dados['titulo'] ?? '');
    $subtitulo    = trim($dados['subtitulo'] ?? '');
    $conteudo     = trim($dados['conteudo'] ?? '');
    $fotoCapa     = trim($dados['foto_capa'] ?? '');
    $linkAmigavel = trim($dados['link_amigavel'] ?? '');
    $destaque     = filter_var($dados['destaque'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $categoria = trim($dados['categoria'] ?? ''); 

    if (empty($titulo) || empty($linkAmigavel)) {
        http_response_code(422);
        echo json_encode(["erro" => "Os campos Título e Link Amigável são obrigatórios."]);
        exit;
    }

    $pdo = ConexaoPostgres::getInstance();
    $rateLimit = new RateLimit();
    $noticiasRepo = new NoticiasDestaque($pdo, $rateLimit);


    $sucesso = $noticiasRepo->cadastrar($titulo, $subtitulo, $conteudo, $fotoCapa, $linkAmigavel, $destaque, $categoria);
    
    if ($sucesso) {
        applog('info', "Notícia processada com sucesso: " . $titulo);
        http_response_code(200);
        echo json_encode(["sucesso" => true, "mensagem" => "Notícia cadastrada com sucesso!"]);
    } else {
        http_response_code(500);
        echo json_encode(["erro" => "Não foi possível salvar a notícia no banco de dados."]);
    }

} catch (\Exception $e) {
    applog('error', "Erro ao salvar notícia: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["erro" => "Erro interno no servidor ao salvar a notícia."]);
}