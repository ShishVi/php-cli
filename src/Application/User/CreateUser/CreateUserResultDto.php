<?php

declare(strict_types=1);

namespace App\Application\User\CreateUser;

final readonly class CreateUserResultDto
{
    public function __construct(
        public int $id,
        public string $name,
        public string $lastName,
        public string $email
    ) {}
}
