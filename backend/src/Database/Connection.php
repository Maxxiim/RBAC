<?php

class Connection
{
    public static function connect(): PDO
    {
        $config = require_once __DIR__ . "/../../config/database.php";

        $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['database']}";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        return new PDO($dsn, $config['username'], $config['password'], $options);
    }
}