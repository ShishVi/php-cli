<?php

namespace App\Infrastructure\Persistence\Mysql;

use App\Infrastructure\Persistence\UserRepositoryInterface;
use App\User\User;
use http\Exception\RuntimeException;

final readonly class MysqlUserRepository implements UserRepositoryInterface
{
    public function __construct(private readonly \PDO $pdo) {}

    public function saveUser(User $user): User
    {
        try {
            $stmt = $this->pdo->prepare('INSERT INTO user (name, last_name, email) VALUES (:name, :last_name, :email)');

            $stmt->execute([
                ':name' => $user->getName(),
                ':last_name' => $user->getLastName(),
                ':email' => $user->getEmail(),
            ]);

            return $user;
        } catch (\PDOException $e) {
            throw new RuntimeException('Не удалось сохранить пользователя', 0, $e);
        }
    }

    public function allUsers(): array
    {
        $rows = $this->pdo->query('SELECT * FROM user')->fetchAll();

        return array_map(static fn (array $row) => User::fromArray($row), $rows);
    }

    public function deleteUser(int $id): int
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM user WHERE id=:id');

            $stmt->execute([
                ':id' => $id,
            ]);
            return $id;
        } catch (\PDOException $e) {
            throw new RuntimeException('Не удалось удалить пользователя', 0, $e);
        }
    }
}
