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
        $intervals = array_filter(
            $this->getProducerIntervals(),
            fn($interval) => $interval['interval'] !== null
        );

        $intervalValues = array_column($intervals, 'interval');

        $minInterval = min($intervalValues);
        $maxInterval = max($intervalValues);

        $min = array_values(array_filter(
            $intervals,
            fn($interval) => $interval['interval'] === $minInterval
        ));

        $max = array_values(array_filter(
            $intervals,
            fn($interval) => $interval['interval'] === $maxInterval
        ));

        return [
            'min' => $min,
            'max' => $max
        ];
    }
}