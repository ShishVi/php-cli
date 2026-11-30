<?php

namespace App\Infrastructure\Persistence\Mysql;

use App\Infrastructure\Persistence\UserRepositoryInterface;
use App\User\User;

final readonly class MysqlUserRepository implements UserRepositoryInterface
{
    public function __construct(private readonly \PDO $pdo) {}

    public function saveUser(User $user): User
    {
        $stmt = $this->pdo->prepare('INSERT INTO user (name, last_name, email) VALUES (:name, :last_name, :email)');

        $stmt->execute([
            ':name' => $user->getName(),
            ':last_name' => $user->getLastName(),
            ':email' => $user->getEmail(),
        ]);

        return $user;
    }

    public function allUsers(): array
    {
        $rows = $this->pdo->query('SELECT * FROM user')->fetchAll();

        return array_map(static fn (array $row) => User::fromArray($row), $rows);
    }

    public function deleteUser(int $id): int
    {
        $stmt = $this->pdo->prepare('DELETE FROM user WHERE id=:id');

        $stmt->execute([
            ':id' => $id,
        ]);

        return $id;
    }
}
