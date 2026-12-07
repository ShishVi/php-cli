<?php

declare(strict_types=1);

use App\Application\User\CreateUser\CreateUserHandle;
use App\Application\User\DeleteUser\DeleteUserHandle;
use App\CommandHandler\Command\AddUserCommand;
use App\CommandHandler\Command\DeleteUserCommand;
use App\CommandHandler\Command\GetAllUsersCommand;
use App\CommandHandler\CommandHandler;
use App\Infrastructure\Persistence\MysqlUserRepositoryFactory;
use App\Infrastructure\Persistence\UserRepositoryFactory;
use App\Infrastructure\Persistence\UserRepositoryInterface;
use DI\ContainerBuilder;
use Faker\Factory as FakerFactory;
use Faker\Generator;
use Psr\Container\ContainerInterface;

$config = require __DIR__.'/config.php';

$builder = new ContainerBuilder();

$builder->addDefinitions([
    'config' => $config,
    UserRepositoryInterface::class => static function () use ($config): UserRepositoryInterface {
        $factory = new UserRepositoryFactory(
            $config,
            new MysqlUserRepositoryFactory(),
        );

        return $factory->create();
    },
    Generator::class => static fn (): Generator => FakerFactory::create('ru_RU'),

    CommandHandler::class => static function (ContainerInterface $container): CommandHandler {
        return new CommandHandler([
            $container->get(DeleteUserCommand::class),
            $container->get(AddUserCommand::class),
            $container->get(GetAllUsersCommand::class),
        ]);
    },
]);

try {
    return $builder->build();
} catch (Exception $e) {
    throw new RuntimeException($e->getMessage());
}
