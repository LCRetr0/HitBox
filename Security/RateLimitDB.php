<?php
 class RateLimit {
    private int $limiteRequisicoes;
    private int $tempoJanela; 

    public function __construct(int $limiteRequisicoes = 5, int $tempoJanela = 2) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->limiteRequisicoes = $limiteRequisicoes;
        $this->tempoJanela = $tempoJanela;
    }

    public function verificar(): void {
        $agora = microtime(true);
        
        if (!isset($_SESSION['rate_limit'])) {
            $_SESSION['rate_limit'] = [];
        }


        $_SESSION['rate_limit'] = array_filter($_SESSION['rate_limit'], function ($timestamp) use ($agora) {
            return ($agora - $timestamp) < $this->tempoJanela;
        });


        applog('info', 'Verificação de limite de requisições realizada.', [
            'agora' => $agora, 
            'requisicoes_Atuais' => count($_SESSION['rate_limit']),
            'limite' => $this->limiteRequisicoes
        ]);

        if (count($_SESSION['rate_limit']) >= $this->limiteRequisicoes) {
            http_response_code(429);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(["erro" => "Muitas requisições. Por favor, aguarde um momento, ou será banido."]);
            
            applog('warning', 'Limite de requisições excedido, possível tentativa de força bruta ou DDoS.', [
                'limiteRequisicoes' => $this->limiteRequisicoes, 
                'tempoJanela' => $this->tempoJanela
            ]);
            exit;
        }


        $_SESSION['rate_limit'][] = $agora;
    }
}