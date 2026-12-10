<?php

namespace App\Infrastructure\Persistence\Mysql;

use App\Infrastructure\Persistence\UserRepositoryInterface;
use App\User\User;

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

            $id = $this->pdo->lastInsertId();
            $user->setID($id);

            return $user;
        } catch (\PDOException $e) {
            throw new \RuntimeException('Не удалось сохранить пользователя', 0, $e);
        }
    }

    public function allUsers(): array
    {
        $rows = $this->pdo->query('SELECT * FROM user')->fetchAll();

        return array_map(function (array $row) {
            return User::fromArray($row)->toArray();
        }, $rows);
    }

    public function deleteUser(int $id): int
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM user WHERE id=:id');

            $stmt->execute([
                ':id' => $id,
            ]);
            if ($stmt->rowCount()) {
                return $id;
            }

            throw new \RuntimeException('Пользователь с ID: '.$id.' не найден!');
        } catch (\RuntimeException $e) {
            throw new \RuntimeException('Не удалось удалить пользователя', 0, $e);
        }
    }
}
