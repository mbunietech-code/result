<?php

namespace App\Http;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Builds the standard response envelope defined in the API Specification §1.4.
 */
final class ApiResponse
{
    public static function ok(mixed $data = null, string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json(array_filter([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], fn ($v) => $v !== null), $status);
    }

    public static function created(mixed $data = null, string $message = 'Created.'): JsonResponse
    {
        return self::ok($data, $message, 201);
    }

    public static function accepted(mixed $data = null, string $message = 'Accepted.'): JsonResponse
    {
        return self::ok($data, $message, 202);
    }

    public static function noContent(): JsonResponse
    {
        return response()->json(null, 204);
    }

    public static function paginated(LengthAwarePaginator $paginator, ?string $resource = null, string $message = 'OK'): JsonResponse
    {
        $collection = $resource
            ? $resource::collection($paginator->getCollection())
            : $paginator->getCollection();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $collection,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public static function error(string $message, string $code, int $status, ?array $errors = null): JsonResponse
    {
        return response()->json(array_filter([
            'success' => false,
            'message' => $message,
            'code' => $code,
            'errors' => $errors,
        ], fn ($v) => $v !== null), $status);
    }

    public static function resource(JsonResource|ResourceCollection $resource, string $message = 'OK', int $status = 200): JsonResponse
    {
        return $resource->additional(['success' => true, 'message' => $message])
            ->response()
            ->setStatusCode($status);
    }
}
