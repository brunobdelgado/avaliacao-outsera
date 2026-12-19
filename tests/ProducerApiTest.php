<?php

namespace Bruno\AvaliacaoOutsera\Tests;

use PHPUnit\Framework\TestCase;
use Bruno\AvaliacaoOutsera\Database\Connection;
use Bruno\AvaliacaoOutsera\Database\Migrations;
use Bruno\AvaliacaoOutsera\Services\CsvImporter;
use Bruno\AvaliacaoOutsera\Services\ProducerService;
use Bruno\AvaliacaoOutsera\Controllers\ProducerController;
use Bruno\AvaliacaoOutsera\Routes\Route;

class ProducerApiTest extends TestCase
{
    private Route $route;

    protected function setUp(): void
    {
        $pdo = Connection::getConnection();

        Migrations::run($pdo);

        $csvImporter = new CsvImporter();

        $csvImporter->import(
            $pdo,
            dirname(__DIR__) . '/data/Movielist.csv'
        );

        $producerService = new ProducerService($pdo);

        $producerController = new ProducerController($producerService);

        $this->route = new Route($producerController);
    }

    public function testReturnsMinAndMaxProducerIntervals(): void
    {
        http_response_code(200);

        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/api/producers/intervals';

        ob_start();

        try {
            $this->route->dispatch();
        } finally {
            $response = ob_get_clean();
        }

        self::assertSame(200, http_response_code());

        $result = json_decode($response, true);

        $expected = [
            'min' => [
                [
                    'producer' => 'Joel Silver',
                    'interval' => 1,
                    'previousWin' => 1990,
                    'followingWin' => 1991
                ]
            ],
            'max' => [
                [
                    'producer' => 'Matthew Vaughn',
                    'interval' => 13,
                    'previousWin' => 2002,
                    'followingWin' => 2015
                ]
            ]
        ];

        self::assertSame($expected, $result);
    }
}
