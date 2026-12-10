<?php

declare(strict_types=1);

namespace App\CommandHandler\Command;

use App\Application\User\CreateUser\CreateUserCommandDto;
use App\Application\User\CreateUser\CreateUserHandle;
use App\CommandHandler\CommandInterface;
use App\Infrastructure\Persistence\UserRepositoryInterface;
use App\User\User;
use Faker\Factory;

final readonly class AddUserCommand implements CommandInterface
{
    public function __construct(
        private CreateUserHandle $handle,
    ) {}

    public function name(): string
    {
        return 'addUser';
    }

    /**
     * @param string[] $args
     *
     */
    public function execute(array $args): void
    {
        $name = $args[0] ?? null;
        $lastName = $args[1] ?? null;
        $email = $args[2] ?? null;

        if (null === $name || null === $lastName) {
            throw new \InvalidArgumentException('Usage: addUser <name> <lastName> <email(optional)>');
        }
        $savedUser = $this->handle->handle(new CreateUserCommandDto($name, $lastName, $email));

        fwrite(STDOUT, "User added: ID- {$savedUser->id} {$savedUser->name} {$savedUser->lastName}");
    }
}
