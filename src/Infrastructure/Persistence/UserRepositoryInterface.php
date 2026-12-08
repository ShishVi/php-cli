<?php

namespace App\Infrastructure\Persistence;

use App\User\User;

interface UserRepositoryInterface
{
    public function saveUser(User $user): User;
    public function allUsers(): array;
    public function deleteUser(int $id): int;
}