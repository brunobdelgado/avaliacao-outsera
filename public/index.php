<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Bruno\AvaliacaoOutsera\Database\Connection;
use Bruno\AvaliacaoOutsera\Database\Migrations;
use Bruno\AvaliacaoOutsera\Services\CsvImporter;
use Bruno\AvaliacaoOutsera\Services\ProducerService;
use Bruno\AvaliacaoOutsera\Controllers\ProducerController;
use Bruno\AvaliacaoOutsera\Routes\Route;

$pdo = Connection::getConnection();

Migrations::run($pdo);

$csvImporter = new CsvImporter();

$csvImporter->import(
    $pdo,
    dirname(__DIR__) . '/data/Movielist.csv'
);

$producerService = new ProducerService($pdo);

$producerController = new ProducerController($producerService);

$route = new Route($producerController);

$route->dispatch();