<?php

namespace Bruno\AvaliacaoOutsera\Services;
use PDO;

class CsvImporter
{
    public function import(PDO $pdo, string $filePath): void
    {
        $file = fopen($filePath, 'r');

        if ($file === false) {
            throw new \RuntimeException('Não foi possível abrir o arquivo CSV.');
        }

        $header = fgetcsv($file, 0, ';', '"', '');

        $movieStatement = $pdo->prepare("
            INSERT INTO movies (year, title, studios, winner)
            VALUES (:year, :title, :studios, :winner)
        ");

        $producerStatement = $pdo->prepare("
            INSERT OR IGNORE INTO producers (name)
            VALUES (:name)
        ");

        $findProducerStatement = $pdo->prepare("
            SELECT id
            FROM producers
            WHERE name = :name
        ");

        $relationshipStatement = $pdo->prepare("
            INSERT INTO movie_producers (movie_id, producer_id)
            VALUES (:movie_id, :producer_id)
        ");

        $producerIds = [];

        try {
            $pdo->beginTransaction();

            while (($row = fgetcsv($file, 0, ';', '"', '')) !== false) {
                $year = (int) $row[0];
                $title = trim($row[1]);
                $studios = trim($row[2]);
                $producerString = trim($row[3]);
                $winner = isset($row[4]) && trim($row[4]) === 'yes' ? 1 : 0;

                $producerString = str_replace(', and ', ', ', $producerString);
                $producerString = str_replace(' and ', ', ', $producerString);

                $movieStatement->execute([
                    ':year' => $year,
                    ':title' => $title,
                    ':studios' => $studios,
                    ':winner' => $winner
                ]);

                $movieId = $pdo->lastInsertId();

                foreach (explode(',', $producerString) as $producer) {
                    $producer = trim($producer);

                    if ($producer === '') {
                        continue;
                    }

                    if (!isset($producerIds[$producer])) {
                        $producerStatement->execute([
                            ':name' => $producer
                        ]);

                        $findProducerStatement->execute([
                            ':name' => $producer
                        ]);

                        $producerIds[$producer] = $findProducerStatement->fetchColumn();
                    }

                    $relationshipStatement->execute([
                        ':movie_id' => $movieId,
                        ':producer_id' => $producerIds[$producer]
                    ]);
                }
            }

            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        } finally {
            fclose($file);
        }
    }
}
