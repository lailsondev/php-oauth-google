<?php

namespace app\database;

use PDO;
use PDOException;

class Connect
{
    private const string DB_FILE = __DIR__ . DIRECTORY_SEPARATOR . 'database.sqlite';

    public static function connect(): PDO
    {
        try {
            $dsn = 'sqlite:' . self::DB_FILE;
            $pdo = new PDO($dsn);

            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $pdo->exec('
                CREATE TABLE IF NOT EXISTS users (
                    id INTEGER PRIMARY KEY,
                    firstName TEXT NOT NULL,
                    lastName TEXT NOT NULL,
                    email TEXT NOT NULL,
                    password TEXT NULL,
                    avatar TEXT NULL
                )
            ');

            return $pdo;

        } catch (PDOException $e) {
            die("Erro na conexão com SQLite: {$e->getMessage()}");
        }
    }
}
