<?php

declare(strict_types=1);

namespace App\CommandHandler\Command;

use App\CommandHandler\CommandInterface;
use App\Infrastructure\Persistence\Json\JsonUserRepository;
use InvalidArgumentException;

final readonly class GetAllUsersCommand implements CommandInterface
{
    public function __construct(
        private JsonUserRepository $userRepository,
    ) {
    }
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
        if ($users === []) {
            throw new InvalidArgumentException('No users found!');
        }
        $headers = array_keys($users[0]);
        fwrite(STDOUT, implode('|', $headers) . PHP_EOL);

        foreach ($users as $user) {
            $str = array_map(static fn ($v) => (string) $v, array_values($user));
            fwrite(STDOUT, implode('|', $str) . PHP_EOL);
        }
    }

}
