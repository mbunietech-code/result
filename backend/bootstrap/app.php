<?php

use App\Exceptions\DomainException;
use App\Http\ApiResponse;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \App\Http\Middleware\ForceJsonResponse::class,
        ]);

        $middleware->alias([
            'tenant' => \App\Http\Middleware\ResolveTenant::class,
            'idempotency' => \App\Http\Middleware\IdempotencyKey::class,
            'active' => \App\Http\Middleware\EnsureUserIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (Throwable $e, Request $request) {
            if (! ($request->is('api/*') || $request->expectsJson())) {
                return null;
            }

            return match (true) {
                $e instanceof ValidationException => ApiResponse::error(
                    'Validation failed.', 'VALIDATION_ERROR', 422, $e->errors(),
                ),
                $e instanceof AuthenticationException => ApiResponse::error(
                    'Authentication required.', 'UNAUTHENTICATED', 401,
                ),
                $e instanceof AuthorizationException => ApiResponse::error(
                    $e->getMessage() ?: 'This action is unauthorized.', 'FORBIDDEN', 403,
                ),
                $e instanceof ModelNotFoundException,
                $e instanceof NotFoundHttpException => ApiResponse::error(
                    'Resource not found.', 'NOT_FOUND', 404,
                ),
                $e instanceof ThrottleRequestsException => ApiResponse::error(
                    'Too many requests. Please slow down.', 'RATE_LIMITED', 429,
                ),
                $e instanceof TokenMismatchException => ApiResponse::error(
                    'Session expired. Please retry.', 'TOKEN_EXPIRED', 419,
                ),
                $e instanceof DomainException => ApiResponse::error(
                    $e->getMessage(), $e->errorCode, $e->status,
                    $e->context !== null ? ['context' => $e->context] : null,
                ),
                $e instanceof HttpExceptionInterface => ApiResponse::error(
                    $e->getMessage() ?: 'Request failed.', 'HTTP_ERROR', $e->getStatusCode(),
                ),
                default => app()->hasDebugModeEnabled()
                    ? null // let Laravel's debug page/handler show details in local
                    : ApiResponse::error('An unexpected error occurred.', 'SERVER_ERROR', 500),
            };
        });
    })->create();
