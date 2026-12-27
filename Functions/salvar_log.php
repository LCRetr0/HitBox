<?php
//serve pra guardar os logs do processamento_dados no Log.txt
require_once 'log/LogConfig.php'; 

$dados = json_decode(file_get_contents('php://input'), true);
if ($dados) {
    applog($dados['nivel'], "[FRONT-END] " . $dados['mensagem']);
}