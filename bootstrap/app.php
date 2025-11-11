<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . "/../routes/web.php",
        api: __DIR__ . "/../routes/api.php",
        commands: __DIR__ . "/../routes/console.php",
        health: "/up",
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            "require-bearer-token" =>
            \App\Http\Middleware\RequireBearerToken::class,
        ]);
        // Ensure JSON is forced before any other API middleware (like auth) runs
        $middleware->prependToGroup(
            "api",
            \App\Http\Middleware\ForceJsonResponse::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $traceId = fn(): string => (string) Str::ulid();

        $problem = function (
            string $type,
            string $title,
            int $status,
            string $code,
            ?string $detail = null,
            array $extra = [],
        ) use ($traceId) {
            $payload = [
                "error" => array_filter([
                    "type" => $type,
                    "title" => $title,
                    "status" => $status,
                    "code" => $code,
                    "detail" => $detail,
                    "trace_id" => $traceId(),
                ]),
            ];

            if (!empty($extra)) {
                $payload["error"] += $extra;
            }

            return response()->json($payload, $status);
        };

        $exceptions->render(
            function (ValidationException $e) use ($problem) {
                if (request()->expectsJson() || request()->is("api/*")) {
                    return $problem(
                        type: "https://example.com/errors/validation",
                        title: "Validation Failed",
                        status: 422,
                        code: "VALIDATION_ERROR",
                        detail: "One or more fields are invalid.",
                        extra: ["fields" => $e->errors()],
                    );
                }
                $errors = $e->errors();
                $firstMessage = null;
                foreach ($errors as $fieldErrors) {
                    if (is_array($fieldErrors) && count($fieldErrors) > 0) {
                        $firstMessage = $fieldErrors[0];
                        break;
                    }
                }
                $firstMessage = $firstMessage ?: "Validation Failed";
                return redirect()
                    ->back()
                    ->with("status", $firstMessage)
                    ->with("status_type", "error")
                    ->withErrors($errors)
                    ->withInput();
            },
        );

        $exceptions->render(
            fn(ModelNotFoundException $e) =>
            request()->expectsJson() || request()->is("api/*")
                ? $problem(
                    type: "https://example.com/errors/not-found",
                    title: "Not Found",
                    status: 404,
                    code: "NOT_FOUND",
                    detail: "Resource not found.",
                )
                : redirect()
                ->back()
                ->with("status", "Resource not found.")
                ->with("status_type", "error"),
        );

        $exceptions->render(
            fn(AuthenticationException $e) =>
            request()->expectsJson() || request()->is("api/*")
                ? $problem(
                    type: "https://example.com/errors/unauthenticated",
                    title: "Unauthenticated",
                    status: 401,
                    code: "UNAUTHENTICATED",
                    detail: $e->getMessage() ?: "Authentication required.",
                )
                : redirect("/login")->with(
                    "status",
                    $e->getMessage() ?: "Authentication required.",
                )->with("status_type", "error"),
        );

        $exceptions->render(
            fn(AuthorizationException $e) =>
            request()->expectsJson() || request()->is("api/*")
                ? $problem(
                    type: "https://example.com/errors/forbidden",
                    title: "Forbidden",
                    status: 403,
                    code: "FORBIDDEN",
                    detail: $e->getMessage()
                        ?:
                        "You are not allowed to perform this action.",
                )
                : redirect()
                ->back()
                ->with(
                    "status",
                    $e->getMessage()
                        ?:
                        "You are not allowed to perform this action.",
                )->with("status_type", "error"),
        );

        $exceptions->render(function (RequestException $e) use ($problem) {
            $status = $e->response?->status() ?? 500;
            $payload = $e->response?->json() ?? [];

            return request()->expectsJson() || request()->is("api/*")
                ? $problem(
                    type: "https://example.com/errors/external_api_error",
                    title: Response::$statusTexts[$status] ??
                        "External API Error",
                    status: $status,
                    code: "EXTERNAL_API_ERROR",
                    detail: $payload["message"] ??
                        "Unexpected response from external API service.",
                )
                : redirect()
                ->back()
                ->with(
                    "status",
                    $payload["message"] ?? "External API Error",
                )->with("status_type", "error");
        });

        $exceptions->render(
            fn(HttpExceptionInterface $e) =>
            request()->expectsJson() || request()->is("api/*")
                ? $problem(
                    type: "about:blank",
                    title: Response::$statusTexts[$e->getStatusCode()] ??
                        "Error",
                    status: $e->getStatusCode(),
                    code: "HTTP_ERROR",
                    detail: $e->getMessage(),
                )
                : redirect()
                ->back()
                ->with(
                    "status",
                    $e->getMessage()
                        ?: (Response::$statusTexts[$e->getStatusCode()] ??
                            "Error"),
                )->with("status_type", "error"),
        );

        $exceptions->render(
            fn(Throwable $e) =>
            request()->expectsJson() || request()->is("api/*")
                ? $problem(
                    type: "https://example.com/errors/server",
                    title: "Server Error",
                    status: 500,
                    code: "SERVER_ERROR",
                    detail: app()->hasDebugModeEnabled()
                        ? $e->getMessage()
                        : "Something went wrong.",
                )
                : redirect()
                ->back()
                ->with(
                    "status",
                    app()->hasDebugModeEnabled()
                        ? $e->getMessage()
                        : "Something went wrong.",
                )->with("status_type", "error"),
        );
    })
    ->create();
