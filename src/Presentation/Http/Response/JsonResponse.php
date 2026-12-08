<?php

declare(strict_types=1);

namespace App\Presentation\Http\Response;

final readonly class JsonResponse
{
    public function __construct(
        private array $data,
        private int $status = 200,
    ) {}

    /**
     * @throws \JsonException
     */
    public function send(): void
    {
        http_response_code($this->status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
