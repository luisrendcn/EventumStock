<?php

declare(strict_types=1);


namespace Inventory\Notifications\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Notifications\Application\UseCases\GetUnreadNotifications;
use Inventory\Notifications\Application\UseCases\MarkAsRead;

final class NotificationController
{
    public function index(Request $request, GetUnreadNotifications $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->query('location_id')));
    }

    public function read(string $id, MarkAsRead $useCase): JsonResponse
    {
        $useCase->execute($id);

        return response()->json(status: 204);
    }
}
