<?php

declare(strict_types=1);

namespace App;

use App\Application\User\CreateUser\CreateUserHandle;
use App\CommandHandler\Command\AddUserCommand;
use App\CommandHandler\Command\DeleteUserCommand;
use App\CommandHandler\Command\GetAllUsersCommand;
use App\CommandHandler\CommandHandler;
use App\Infrastructure\Persistence\MysqlUserRepositoryFactory;
use App\Infrastructure\Persistence\UserRepositoryFactory;
use Faker\Factory;
use Dotenv\Dotenv;



include_once __DIR__.'/vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, 'Usage console!');

    exit(2);
}

try {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    $config = require __DIR__.'/config/config.php';
    $repositoryFactory = new UserRepositoryFactory($config, new MysqlUserRepositoryFactory());
    $repository = $repositoryFactory->create();
    $locale = new Factory();
    $handle = new CreateUserHandle($repository, $locale);
    $commands = [
        new AddUserCommand($handle),
        new GetAllUsersCommand($repository),
        new DeleteUserCommand($repository),
    ];
    $handler = new CommandHandler($commands);
    $handler->checkCommand($argv);
} catch (\InvalidArgumentException $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");

    exit(2);
}
