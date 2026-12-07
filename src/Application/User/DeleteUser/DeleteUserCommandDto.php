<?php

declare(strict_types=1);

namespace App\Application\User\DeleteUser;

final readonly class DeleteUserCommandDto
{
    public function __construct(
        public int $id
    ) {}
}
