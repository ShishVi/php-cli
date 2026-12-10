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
        try {
            if (!$command->id) {
                throw new \InvalidArgumentException('Укажите ID пользователя!');
            }
            $deleteUser = $this->userRepository->deleteUser($command->id);

            return new DeleteUserResultDto(
                $deleteUser
            );
        } catch (\RuntimeException $e) {
            throw new \RuntimeException('Не удалось удалить пользователя', 0, $e);
        }
    }
}
