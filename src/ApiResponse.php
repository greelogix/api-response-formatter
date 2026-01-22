<?php

namespace GreeLogix\ApiResponseFormatter;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Create a successful response.
     *
     * @param  mixed  $data
     * @param  string|null  $message
     * @param  int|null  $status
     * @param  array|null  $meta
     * @return JsonResponse
     */
    public static function success($data, ?string $message = null, ?int $status = null, ?array $meta = null): JsonResponse
    {
        $manager = app(ApiResponseManager::class);
        return $manager->success($data, $message, $status, $meta);
    }

    /**
     * Create a successful response for created resources.
     *
     * @param  mixed  $data
     * @param  string|null  $message
     * @param  int|null  $status
     * @return JsonResponse
     */
    public static function created($data, ?string $message = null, ?int $status = null): JsonResponse
    {
        $finalStatus = $status ?? config('gl-api-response-formatter.status_codes.created', 201);
        $manager = app(ApiResponseManager::class);
        return $manager->success($data, $message, $finalStatus);
    }

    /**
     * Create an error response.
     *
     * @param  string|null  $message
     * @param  array|null  $errors
     * @param  int|null  $status
     * @return JsonResponse
     */
    public static function error(?string $message = null, ?array $errors = null, ?int $status = null): JsonResponse
    {
        $manager = app(ApiResponseManager::class);
        return $manager->error($message, $errors, $status);
    }

    /**
     * Create a validation error response.
     *
     * @param  array|null  $errors
     * @param  string|null  $message
     * @return JsonResponse
     */
    public static function validationError(?array $errors = null, ?string $message = null): JsonResponse
    {
        $status = config('gl-api-response-formatter.status_codes.validation', 422);
        $manager = app(ApiResponseManager::class);
        return $manager->error($message, $errors, $status);
    }

    /**
     * Create a not found error response.
     *
     * @param  string|null  $message
     * @return JsonResponse
     */
    public static function notFound(?string $message = null): JsonResponse
    {
        $status = config('gl-api-response-formatter.status_codes.not_found', 404);
        $manager = app(ApiResponseManager::class);
        return $manager->error($message, null, $status);
    }

    /**
     * Create an unauthorized error response.
     *
     * @param  string|null  $message
     * @return JsonResponse
     */
    public static function unauthorized(?string $message = null): JsonResponse
    {
        $status = config('gl-api-response-formatter.status_codes.unauthorized', 401);
        $manager = app(ApiResponseManager::class);
        return $manager->error($message, null, $status);
    }
}

