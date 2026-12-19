<?php

namespace Bruno\AvaliacaoOutsera\Database;

use PDO;

class Migrations
{
    public static function run(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS movies (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                year INTEGER NOT NULL,
                title TEXT NOT NULL,
                studios TEXT,
                winner INTEGER DEFAULT 0
            );

            CREATE TABLE IF NOT EXISTS producers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE
            );

            CREATE TABLE IF NOT EXISTS movie_producers (
                movie_id INTEGER NOT NULL,
                producer_id INTEGER NOT NULL,
                PRIMARY KEY (movie_id, producer_id),
                FOREIGN KEY (movie_id) REFERENCES movies(id),
                FOREIGN KEY (producer_id) REFERENCES producers(id)
            );
        ");
    }
}
