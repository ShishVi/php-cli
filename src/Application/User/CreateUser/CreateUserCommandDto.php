<?php
declare(strict_types=1);

namespace App\Application\User\CreateUser;

final readonly class CreateUserCommandDto
{
    public function __construct(
        public string $name,
        public string $lastName,
        public ?string $email,
    ) {}
}
