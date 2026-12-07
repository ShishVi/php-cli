<?php

declare(strict_types=1);

namespace App\CommandHandler\Command;

use App\Application\User\ListUsers\ListUsersHandler;
use App\CommandHandler\CommandInterface;
use SebastianBergmann\Diff\Exception;

final readonly class GetAllUsersCommand implements CommandInterface
{
    public function __construct(
        private ListUsersHandler $handle,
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
        try {
            $users = $this->handle->handle();

            if ([] === $users) {
                throw new \InvalidArgumentException('No users found!');
            }
            $headers = array_keys($users[0]);
            fwrite(STDOUT, implode('|', $headers).PHP_EOL);

            foreach ($users as $user) {
                $str = array_map(static fn ($v) => (string) $v, array_values($user));
                fwrite(STDOUT, implode('|', $str).PHP_EOL);
            }
        } catch (Exception $e) {
            fwrite(STDERR, 'Errors: '.$e->getMessage());
        }
    }
}
