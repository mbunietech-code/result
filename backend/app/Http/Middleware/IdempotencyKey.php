<?php

namespace App\Http\Middleware;

use App\Http\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * API Specification §1.9. For side-effectful POSTs, an `Idempotency-Key` header makes the
 * operation safely retryable: the first response is cached for 24h and replayed for the same
 * key + body; a different body with the same key is rejected 409.
 *
 * Usage: ->middleware('idempotency')          (optional key)
 *        ->middleware('idempotency:required')  (key is mandatory)
 */
class IdempotencyKey
{
    public function handle(Request $request, Closure $next, ?string $mode = null): Response
    {
        $key = $request->header('Idempotency-Key');

        if ($key === null || $key === '') {
            if ($mode === 'required') {
                return ApiResponse::error('An Idempotency-Key header is required for this request.', 'VALIDATION_ERROR', 422);
            }

            return $next($request);
        }

        $userId = $request->user()?->getAuthIdentifier() ?? 'guest';
        $cacheKey = "idem:{$userId}:{$key}";
        $bodyHash = hash('sha256', $request->getContent());

        $existing = Cache::get($cacheKey);

        if ($existing !== null) {
            if ($existing['body_hash'] !== $bodyHash) {
                return ApiResponse::error(
                    'This Idempotency-Key was already used with a different request body.',
                    'IDEMPOTENCY_REPLAY',
                    409,
                );
            }

            return response()->json($existing['payload'], $existing['status'])
                ->header('Idempotency-Replayed', 'true');
        }

        /** @var Response $response */
        $response = $next($request);

        if ($response->getStatusCode() < 500) {
            Cache::put($cacheKey, [
                'body_hash' => $bodyHash,
                'status' => $response->getStatusCode(),
                'payload' => json_decode($response->getContent(), true),
            ], now()->addHours(24));
        }

        return $response;
    }
}
