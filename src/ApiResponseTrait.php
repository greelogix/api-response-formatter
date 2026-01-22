<?php

namespace GreeLogix\ApiResponseFormatter;

use Illuminate\Http\JsonResponse;

trait ApiResponseTrait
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
    protected function successResponse($data, ?string $message = null, ?int $status = null, ?array $meta = null): JsonResponse
    {
        return ApiResponse::success($data, $message, $status, $meta);
    }

    /**
     * Create an error response.
     *
     * @param  string|null  $message
     * @param  array|null  $errors
     * @param  int|null  $status
     * @return JsonResponse
     */
    protected function errorResponse(?string $message = null, ?array $errors = null, ?int $status = null): JsonResponse
    {
        return ApiResponse::error($message, $errors, $status);
    }
}

