<?php

namespace Core\Database;

use Core\Support\Config;
use PDOException;

class Connection
{
    private static ?\PDO $connection = null;

    public static function getInstance(): \PDO
    {
        if (self::$connection) {
            return self::$connection;
        }

        $config = Config::database();

        $dsn = \sprintf(
            "%s:host=%s;port=%d;dbname=%s;charset=%s",
            $config["connection"],
            $config["host"],
            $config["port"],
            $config["dbname"],
            $config["charset"]
        );


        try {
            self::$connection = new \PDO(
                $dsn,
                $config["username"],
                $config["password"],
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    \PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return self::$connection;
        } catch (PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    private static function disconnect(): void
    {
        self::$connection = null;
    }
}