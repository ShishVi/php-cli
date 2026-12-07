<?php

declare(strict_types=1);

namespace App\Application\User\ListUsers;

use App\Infrastructure\Persistence\UserRepositoryInterface;

final readonly class ListUsersHandler
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(): array
    {
        return $this->userRepository->allUsers();
    }
}
