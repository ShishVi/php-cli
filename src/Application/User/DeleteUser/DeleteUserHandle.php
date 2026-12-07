<?php

declare(strict_types=1);

namespace App\Application\User\DeleteUser;

use App\Infrastructure\Persistence\UserRepositoryInterface;

final readonly class DeleteUserHandle
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function handle(DeleteUserCommandDto $command): DeleteUserResultDto
    {
        if (!$command->id) {
            throw new \InvalidArgumentException('Укажите ID пользователя!');
        }
        $deleteUser = $this->userRepository->deleteUser($command->id);
        return new DeleteUserResultDto(
            $deleteUser
        );
    }
}
