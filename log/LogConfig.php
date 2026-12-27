<?php

function appLog(string $level, string $message, array $context = []): void
{
   
    $logDir = __DIR__;

    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $logFile = $logDir . '/Logs.txt';


    $contextString = !empty($context) ? ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) : '';

    $linha = sprintf(
        "[%s] [%s] %s%s%s",
        date('Y-m-d H:i:s'),
        strtoupper($level),
        $message,
        $contextString,
        PHP_EOL
    );

    file_put_contents($logFile, $linha, FILE_APPEND);
}


/* appLog('info', 'Usuário acessou a API');
appLog('warning', 'Tentativa de acesso sem token', ['ip' => '192.168.1.10']);
appLog('error', 'Erro ao conectar no banco', ['code' => 500]); */