<?php

declare(strict_types=1);

namespace App\CommandHandler\Command;

use App\CommandHandler\CommandInterface;
use App\Infrastructure\Persistence\UserRepositoryInterface;

final readonly class GetAllUsersCommand implements CommandInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {}

    public function name(): string
    {
        return 'getAllUsers';
    }

    /**
     * @param string[] $args
     */
    public function execute(array $args): void
    {
        $users = $this->userRepository->allUsers();
        var_dump($users);
        if ([] === $users) {
            throw new \InvalidArgumentException('No users found!');
        }
        $headers = array_keys($users[0]);
        fwrite(STDOUT, implode('|', $headers).PHP_EOL);

        foreach ($users as $user) {
            $str = array_map(static fn ($v) => (string) $v, array_values($user));
            fwrite(STDOUT, implode('|', $str).PHP_EOL);
        }
    }
}
