<?php

declare(strict_types=1);

namespace App;

use App\CommandHandler\CommandHandler;
use Dotenv\Dotenv;

include_once __DIR__.'/vendor/autoload.php';

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, 'Usage console!');
    exit(2);
}

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$container = require __DIR__.'/config/container.php';

try {
    /** @var CommandHandler $handler */
    $handler = $container->get(CommandHandler::class);
    $handler->checkCommand($argv);

    exit(0);
} catch (\InvalidArgumentException $e) {
    fwrite(STDERR, "Usage error: {$e->getMessage()}\n");

    exit(64);
} catch (\Throwable $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\n");

    exit(1);
}
