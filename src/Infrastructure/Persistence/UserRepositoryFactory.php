<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Infrastructure\Persistence\Json\JsonUserRepository;

final readonly class UserRepositoryFactory
{
    public function __construct(
        private array $config,
        private MysqlUserRepositoryFactory $mysqlFactory
    ) {}

    public function create(): UserRepositoryInterface
    {

        return match ($this->config['db_source']) {
            'mysql' => $this->mysqlFactory->create($this->config['mysql']),
            'json' => new JsonUserRepository($this->config['json_path']),
            default => throw new \InvalidArgumentException(
                "Unknown DB_SOURCE: {$this->config['db_source']}"
            ),
        };
    }
}
