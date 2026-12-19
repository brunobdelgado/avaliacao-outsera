<?php
namespace Bruno\AvaliacaoOutsera\Database;

use PDO;

class Connection
{
    public static function getConnection(): PDO
    {
        $pdo = new PDO('sqlite::memory:');

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec('PRAGMA foreign_keys = ON');

        return $pdo;
    }
}
