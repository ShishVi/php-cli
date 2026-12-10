<?php

declare(strict_types=1);

namespace App\Application\User\CreateUser;

use App\Infrastructure\Persistence\UserRepositoryInterface;
use App\User\User;
use Faker\Factory;

final readonly class CreateUserHandle
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
        private Factory $locale
    ) {}

    public function handle(CreateUserCommandDto $command): CreateUserResultDto
    {
        if ('' === $command->name || '' === $command->lastName) {
            throw new \InvalidArgumentException('Имя или Фамилия не заполнена!');
        }

        if (null === $command->email) {
            $email = $this->locale::create('ru_RU')->email();
        } else {
            $email = $command->email;
            if (false === filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \InvalidArgumentException('Проверьте почту!');
            }
        }

        $saved = $this->userRepository->saveUser(new User(null, $command->name, $command->lastName, $email));

        return new CreateUserResultDto(
            $saved->getID(),
            $saved->getName(),
            $saved->getLastName(),
            $saved->getEmail(),
        );
    }
}
