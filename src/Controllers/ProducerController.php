<?php

namespace Bruno\AvaliacaoOutsera\Controllers;

use Bruno\AvaliacaoOutsera\Services\ProducerService;

class ProducerController
{
    public function __construct(
        private ProducerService $producerService
    ) {}

    public function getIntervals(): void
    {
        $result = $this->producerService->getMinMaxIntervals();

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $result,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );
    }
}