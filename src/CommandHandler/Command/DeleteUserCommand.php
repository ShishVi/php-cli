<?php

declare(strict_types=1);

namespace App\CommandHandler\Command;

use App\Application\User\DeleteUser\DeleteUserCommandDto;
use App\Application\User\DeleteUser\DeleteUserHandle;
use App\CommandHandler\CommandInterface;

final readonly class DeleteUserCommand implements CommandInterface
{
    public function __construct(
        private DeleteUserHandle $handle,
    ) {}

    public function name(): string
    {
        return 'deleteUser';
    }

    /**
     * @param string[] $args
     */
    public function execute(array $args): void
    {
        try {
            $id = (int) $args[0];
            $userID = $this->handle->handle(new DeleteUserCommandDto($id));
            fwrite(STDOUT, 'Пользователь с ID: '.$userID->id.' успешно удален!');
        } catch (\RuntimeException $e) {
            fwrite(STDERR, 'Errors: '.$e->getMessage());
        }
    }
}
