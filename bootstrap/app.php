<?php

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Behind the Coolify proxy: keep https and the real client IP
        $middleware->trustProxies(at: '*');

        // Apply SetApiLocale middleware to all API routes
        $middleware->api(append: [
            \App\Http\Middleware\SetApiLocale::class,
        ]);

        // Interactions need a confirmed email (JSON 403 instead of Laravel's redirect)
        $middleware->alias([
            'verified' => \App\Http\Middleware\EnsureReaderEmailIsVerified::class,
            // Suspended readers cannot interact, even with a token issued before the suspension
            'active' => \App\Http\Middleware\EnsureReaderIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Helper function to check if request is API/Dashboard/Filament
        $isApiRequest = function (Request $request): bool {
            return $request->expectsJson()
                || $request->is('api/*');
                // || $request->is('admin/*')      // Filament admin panel
                // || $request->is('app/*');       // Filament app panel (if using multi-panel)
        };

        // Helper function to format JSON response
        $formatResponse = function (string $code, string $message, int $statusCode = 422, array $errors = []): \Illuminate\Http\JsonResponse {
            $response = [
                'status' => false,
                'message' => $message,
                'data' => (object)[],
            ];

            return response()->json($response, $statusCode);
        };

        // Helper function for login redirect
        $redirectToLogin = function (Request $request) {
            // Redirect to Filament login if request is from Filament panel
            if ($request->is('admin*')) {
                return redirect('/admin/login');
            }
            if ($request->is('app/*')) {
                return redirect('/app/login');
            }

            // Standard Laravel login
            try {
                return redirect()->route('login');
            } catch (\Exception $e) {
                return redirect('/login');
            }
        };

        // Handle RouteNotFoundException (Session expired)
        $exceptions->render(function (RouteNotFoundException $e, Request $request) use ($isApiRequest, $formatResponse, $redirectToLogin) {
            if ($isApiRequest($request)) {
                return $formatResponse('unauthenticated', 'Session expired', 401);
            }
            return $redirectToLogin($request);
        });

        // Handle AuthenticationException
        $exceptions->render(function (AuthenticationException $e, Request $request) use ($isApiRequest, $formatResponse, $redirectToLogin) {
            if ($isApiRequest($request)) {
                return $formatResponse('authentication_error', 'Unauthenticated', 401);
            }
            return $redirectToLogin($request);
        });

        // Handle AuthorizationException
        $exceptions->render(function (AuthorizationException $e, Request $request) use ($isApiRequest, $formatResponse) {
            if ($isApiRequest($request)) {
                return $formatResponse('unauthorized', 'This action is unauthorized', 403);
            }
            return redirect()->back()->with('error', 'This action is unauthorized');
        });

        // Handle ModelNotFoundException
        $exceptions->render(function (ModelNotFoundException $e, Request $request) use ($isApiRequest, $formatResponse) {
            if ($isApiRequest($request)) {
                return $formatResponse('not_found', $e->getMessage() ?: 'Resource not found', 404);
            }
            // Fallback for web requests
            return redirect()->back()->with('error', 'Resource not found');
        });

        // Handle NotFoundHttpException
        $exceptions->render(function (NotFoundHttpException $e, Request $request) use ($isApiRequest, $formatResponse) {
            if ($isApiRequest($request)) {
                return $formatResponse('not_found', $e->getMessage() ?: 'Page not found', 404);
            }
            // Fallback for web requests
            return redirect()->back()->with('error', 'Page not found');
        });


        // Handle ValidationException
        $exceptions->render(function (ValidationException $e, Request $request) use ($isApiRequest, $formatResponse) {
            if ($isApiRequest($request)) {
                $message = collect($e->errors())->flatten()->first() ?: 'Validation failed';

                return $formatResponse(
                    'validation_error',
                    $message,
                    422,
                    $e->errors()
                );
            }

            // For Web Form (Blade) requests
            return redirect()
                ->back()
                ->withInput($request->input())
                ->withErrors($e->errors());
        });
        // Handle BadRequestHttpException
        $exceptions->render(function (BadRequestHttpException $e, Request $request) use ($formatResponse) {
            return $formatResponse('bad_request', $e->getMessage() ?: 'Bad request', 400);
        });

        // Handle ThrottleRequestsException
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) use ($formatResponse) {
            return $formatResponse('too_many_requests', $e->getMessage() ?: 'Too many requests', 429);
        });

        // Handle RuntimeException
        $exceptions->render(function (RuntimeException $e, Request $request) use ($isApiRequest, $formatResponse) {
            // HttpException extends RuntimeException: let its own handler keep the real status (403, 409…)
            if ($e instanceof HttpException) {
                return null;
            }
            if ($isApiRequest($request)) {
                return $formatResponse('runtime_error', $e->getMessage() ?: 'Runtime error', 422);
            }
            return null;
        });

        // Handle null assignment errors
        $exceptions->render(function (Error $e, Request $request) use ($isApiRequest, $formatResponse) {
            if (str_contains($e->getMessage(), 'Attempt to assign property')) {
                if ($isApiRequest($request)) {
                    return $formatResponse(
                        'null_assignment_error',
                        'A required object was not found or initialized',
                        400
                    );
                }
            }
            return null; // Let other handlers process it
        });

        // Handle generic HttpException
        $exceptions->render(function (HttpException $e, Request $request) use ($isApiRequest, $formatResponse) {
            if ($isApiRequest($request)) {
                return $formatResponse(
                    'http_error',
                    $e->getMessage() ?: 'An HTTP error occurred',
                    $e->getStatusCode()
                );
            }
            return null;
        });

        // Handle all other exceptions for API requests
        $exceptions->render(function (\Exception $e, Request $request) use ($isApiRequest, $formatResponse) {
            if ($isApiRequest($request)) {
                // Try to get status code if available
                $statusCode = 500;
                if ($e instanceof HttpException) {
                    $statusCode = 422;
                }

                return $formatResponse(
                    'error',
                    $e->getMessage() ?: 'An error occurred',
                    422
                );
            }
            return null; // Let Laravel handle it normally
        });

    })->create();
