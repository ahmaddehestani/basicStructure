<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->shouldRenderJsonWhen(static fn (Request $request, Throwable $e): bool =>
            $request->is('api/*') || $request->expectsJson()
        );

        $this->renderable(function (Throwable $exception, Request $request): ?JsonResponse {
            if (! $request->is('api/*') || $exception instanceof HttpResponseException) {
                return null;
            }

            $statusCode = match (true) {
                $exception instanceof ValidationException => $exception->status,
                $exception instanceof AuthenticationException => 401,
                $exception instanceof AuthorizationException => $exception->hasStatus() ? $exception->status() : 403,
                $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
                default => 500,
            };

            $payload = ['message' => $this->apiErrorMessage($statusCode)];

            if ($exception instanceof ValidationException) {
                $payload['message'] = $exception->getMessage();
                $payload['errors'] = $exception->errors();
            }

            $headers = $exception instanceof HttpExceptionInterface ? $exception->getHeaders() : [];

            return response()->json($payload, $statusCode, $headers);
        });
    }

    private function apiErrorMessage(int $statusCode): string
    {
        return match ($statusCode) {
            400 => 'Bad request.',
            401 => 'Unauthenticated.',
            403 => 'Forbidden.',
            404 => 'Not found.',
            405 => 'Method not allowed.',
            409 => 'Conflict.',
            413 => 'Payload too large.',
            415 => 'Unsupported media type.',
            422 => 'Unprocessable entity.',
            429 => 'Too many requests.',
            503 => 'Service unavailable.',
            default => 'An unexpected error occurred.',
        };
    }
}
