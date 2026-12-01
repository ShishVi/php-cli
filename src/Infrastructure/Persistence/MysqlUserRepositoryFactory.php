<?php

namespace App\Infrastructure\Persistence;

use App\Infrastructure\Persistence\Mysql\MysqlUserRepository;
final class MysqlUserRepositoryFactory
{
    public function create(array $data): MysqlUserRepository
    {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $data['host'],
                $data['port'],
                $data['database']
            );

            $pdo = new \PDO($dsn, $data['user'], $data['password'], [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            return new MysqlUserRepository($pdo);
        } catch (\Exception $e) {
            throw new \RuntimeException('Не удалось подключится к базе данных!', 0, $e);
        }
    }
}
