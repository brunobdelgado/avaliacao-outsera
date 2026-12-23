<?php

namespace Bruno\AvaliacaoOutsera\Tests;

use Bruno\AvaliacaoOutsera\Database\Migrations;
use Bruno\AvaliacaoOutsera\Services\CsvImporter;
use PDO;
use PHPUnit\Framework\TestCase;

class CsvImporterTest extends TestCase
{
    private PDO $pdo;
    private string $filePath;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');

        Migrations::run($this->pdo);

        $this->filePath = tempnam(sys_get_temp_dir(), 'movies_');
    }

    protected function tearDown(): void
    {
        if (file_exists($this->filePath)) {
            unlink($this->filePath);
        }
    }

    public function testImportsMoviesAndReusesExistingProducers(): void
    {
        file_put_contents(
            $this->filePath,
            implode(PHP_EOL, [
                'year;title;studios;producers;winner',
                '1980;Movie One;Studio A;Joel Silver, John Doe;yes',
                '1981;Movie Two;Studio B;Joel Silver, Jane Doe;no'
            ])
        );

        $importer = new CsvImporter();
        $importer->import($this->pdo, $this->filePath);

        $movies = $this->pdo
            ->query('SELECT COUNT(*) FROM movies')
            ->fetchColumn();

        $producers = $this->pdo
            ->query('SELECT COUNT(*) FROM producers')
            ->fetchColumn();

        $relationships = $this->pdo
            ->query('SELECT COUNT(*) FROM movie_producers')
            ->fetchColumn();

        $this->assertSame(2, (int) $movies);
        $this->assertSame(3, (int) $producers);
        $this->assertSame(4, (int) $relationships);
    }
}
