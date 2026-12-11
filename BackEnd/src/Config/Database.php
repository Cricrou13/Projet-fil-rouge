<?php

declare(strict_types=1);

namespace App\Config;

use Dotenv\Dotenv;
use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public function connect(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $envPath = dirname(__DIR__, 2);
        if (is_file($envPath . '/.env')) {
            $dotenv = Dotenv::createImmutable($envPath);
            $dotenv->safeLoad();
        }

        $host = $this->getEnvValue('DATABASE_HOST', '127.0.0.1');
        $port = $this->getEnvValue('DATABASE_PORT', '3306');
        $dbname = $this->getEnvValue('DATABASE_NAME', 'infintime');
        $user = $this->getEnvValue('DATABASE_USERNAME', 'root');
        $password = $this->getEnvValue('DATABASE_PASSWORD', '');

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $host,
            $port,
            $dbname
        );

        try {
            self::$pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            throw new PDOException('Erreur de connexion à la base de données : ' . $e->getMessage(), (int) $e->getCode(), $e);
        }

        return self::$pdo;
    }

    private function getEnvValue(string $key, string $default): string
    {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string) $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return (string) $_SERVER[$key];
        }
        $env = getenv($key);
        if ($env !== false && $env !== '') {
            return (string) $env;
        }

        return $default;
    }
}