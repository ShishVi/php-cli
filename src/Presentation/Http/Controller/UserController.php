<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controller;

use App\Application\User\CreateUser\CreateUserCommandDto;
use App\Application\User\CreateUser\CreateUserHandle;
use App\Application\User\DeleteUser\DeleteUserCommandDto;
use App\Application\User\DeleteUser\DeleteUserHandle;
use App\Application\User\ListUsers\ListUsersHandle;
use App\Presentation\Http\Response\JsonResponse;

final readonly class UserController
{
    public function __construct(
        private CreateUserHandle $createUserHandle,
        private DeleteUserHandle $deleteUserHandle,
        private ListUsersHandle $listUsersHandler,
    ) {}

    public function listUsers(): JsonResponse
    {
        $users = $this->listUsersHandler->handle();

        return new JsonResponse(
            $users
        );
    }

    public function createUser(): JsonResponse
    {
        $body = file_get_contents('php://input');

        if (false === $body || '' === $body) {
            return new JsonResponse(['error' => 'Empty body'], 400);
        }

        try {
            $data = json_decode($body, true, 1024, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return new JsonResponse(['error' => 'Invalid JSON'], 400);
        }

        try {
            $result = $this->createUserHandle->handle(
                new CreateUserCommandDto(
                    $data['name'] ?? '',
                    $data['last_name'] ?? '',
                    $data['email'] ?? null,
                )
            );
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 422);
        }

        return new JsonResponse([
            'id' => $result->id,
            'name' => $result->name,
            'last_name' => $result->lastName,
            'email' => $result->email,
        ], 201);
    }

    public function deleteUser(int $id): JsonResponse
    {
        if ($id <= 0) {
            return new JsonResponse(['error' => 'Invalid ID'], 400);
        }

        try {
            $this->deleteUserHandle->handle(new DeleteUserCommandDto($id));
        } catch (\RuntimeException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 404);
        }

        return new JsonResponse(['deleted User' => $id]);
    }
}
