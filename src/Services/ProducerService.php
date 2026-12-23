<?php

namespace Bruno\AvaliacaoOutsera\Services;

use PDO;

class ProducerService
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function getProducerIntervals(): array
    {
        $statement = $this->pdo->query("
            SELECT
            p.name AS producer,
            m.year - LAG(m.year) OVER (
                PARTITION BY p.id
                ORDER BY m.year
            ) AS interval,
            LAG(m.year) OVER (
                PARTITION BY p.id
                ORDER BY m.year
            ) AS previousWin,
            m.year AS followingWin
            FROM producers p
            INNER JOIN movie_producers mp ON mp.producer_id = p.id
            INNER JOIN movies m ON m.id = mp.movie_id
            WHERE m.winner = 1
            ORDER BY p.name, m.year
        ");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMinMaxIntervals(): array
    {
        $minInterval = null;
        $maxInterval = null;
        $min = [];
        $max = [];

        foreach ($this->getProducerIntervals() as $interval) {
            if ($interval['interval'] === null) {
                continue;
            }

            $currentInterval = $interval['interval'];

            if ($minInterval === null || $currentInterval < $minInterval) {
                $minInterval = $currentInterval;
                $min = [$interval];
            } elseif ($currentInterval == $minInterval) {
                $min[] = $interval;
            }

            if ($maxInterval === null || $currentInterval > $maxInterval) {
                $maxInterval = $currentInterval;
                $max = [$interval];
            } elseif ($currentInterval == $maxInterval) {
                $max[] = $interval;
            }
        }

        return [
            'min' => $min,
            'max' => $max
        ];
    }
}