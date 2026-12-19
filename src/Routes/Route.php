<?php

namespace Bruno\AvaliacaoOutsera\Routes;

use Bruno\AvaliacaoOutsera\Controllers\ProducerController;

class Route
{
    public function __construct(
        private ProducerController $producerController
    ) {}

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if ($uri === '/api/producers/intervals') {
            if ($method === 'GET') {
                $this->producerController->getIntervals();
                return;
            }

            header('Allow: GET');

            http_response_code(405);

            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'error' => 'Método não permitido'
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        http_response_code(404);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'error' => 'Rota não encontrada'
        ], JSON_UNESCAPED_UNICODE);
    }
}