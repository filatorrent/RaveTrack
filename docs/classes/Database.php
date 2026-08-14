<?php
declare(strict_types=1);

class Database
{
    private static ?PDO $instance = null;

    private function __construct() {}

    private function __clone() {}

    public static function getInstance(): PDO
    {
        // Pokud instance ještě není vytvořená, vytvoříme ji
        if (self::$instance === null) {
            // Vytvoření nové PDO instance pro připojení k MySQL databázi
            self::$instance = new PDO(
                'mysql:host=localhost;dbname=ravetrack;charset=utf8mb4', // DSN (data source name)
                'root', // Uživatelské jméno pro připojení k DB
                '', // Heslo pro připojení k DB
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Chybové hlášení jako výjimky (lepší pro ladění)
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Výchozí režim načítání dat: asociativní pole
                ]
            );
        }

        // Pokud již existuje instance, vrátí se ta sama
        return self::$instance;
    }
}