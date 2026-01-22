<?php

namespace GreeLogix\ApiResponseFormatter;

use GreeLogix\ApiResponseFormatter\Formatters\CustomFormatter;
use GreeLogix\ApiResponseFormatter\Formatters\FormatterInterface;
use GreeLogix\ApiResponseFormatter\Formatters\JsendFormatter;
use GreeLogix\ApiResponseFormatter\Formatters\JsonApiFormatter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class ApiResponseManager
{
    /**
     * Get the configured formatter instance.
     *
     * @return FormatterInterface
     */
    protected function getFormatter(): FormatterInterface
    {
        $format = config('gl-api-response-formatter.format', 'custom');

        return match ($format) {
            'jsend' => new JsendFormatter(),
            'json_api' => new JsonApiFormatter(),
            default => new CustomFormatter(),
        };
    }

    /**
     * Create a successful response.
     *
     * @param  mixed  $data
     * @param  string|null  $message
     * @param  int|null  $status
     * @param  array|null  $meta
     * @return JsonResponse
     */
    public function success($data, ?string $message = null, ?int $status = null, ?array $meta = null): JsonResponse
    {
        // Detect response type and extract data
        $responseType = $this->detectResponseType($data);
        $extractedData = $this->extractData($data, $responseType);
        $pagination = $this->extractPagination($data, $responseType);

        // Get message
        $finalMessage = $this->getMessage($message, $responseType);

        // Get status code
        $finalStatus = $status ?? config('gl-api-response-formatter.status_codes.success', 200);

        // Format response
        $formatter = $this->getFormatter();
        $formatted = $formatter->formatSuccess($extractedData, $finalMessage, $meta, $pagination);

        return response()->json($formatted, $finalStatus);
    }

    /**
     * Create an error response.
     *
     * @param  string|null  $message
     * @param  array|null  $errors
     * @param  int|null  $status
     * @return JsonResponse
     */
    public function error(?string $message = null, ?array $errors = null, ?int $status = null): JsonResponse
    {
        // Determine status code
        $finalStatus = $status ?? $this->determineErrorStatus($errors);

        // Get message
        $finalMessage = $message;
        if ($finalMessage === null && config('gl-api-response-formatter.messages_enabled', true)) {
            $finalMessage = config('gl-api-response-formatter.message_error', 'Something went wrong.');
        }

        // Format response
        $formatter = $this->getFormatter();
        
        // Handle JSend server errors (5xx)
        if ($formatter instanceof JsendFormatter && $finalStatus >= 500) {
            $formatted = $formatter->formatServerError($finalMessage, $errors);
        } else {
            $formatted = $formatter->formatError($finalMessage, $errors);
        }

        return response()->json($formatted, $finalStatus);
    }

    /**
     * Detect the type of response data.
     *
     * @param  mixed  $data
     * @return string
     */
    protected function detectResponseType($data): string
    {
        if ($data instanceof LengthAwarePaginator || $data instanceof Paginator) {
            return 'paginated';
        }

        if ($data instanceof ResourceCollection) {
            return 'resource_collection';
        }

        if (config('gl-api-response-formatter.resource_support', true)) {
            if ($data instanceof JsonResource) {
                return 'resource';
            }
        }

        if ($data instanceof Collection || (is_array($data) && $this->isCollectionArray($data))) {
            return 'collection';
        }

        return 'single';
    }

    /**
     * Check if array is a collection (has numeric keys starting from 0).
     *
     * @param  array  $data
     * @return bool
     */
    protected function isCollectionArray(array $data): bool
    {
        if (empty($data)) {
            return false;
        }

        $keys = array_keys($data);
        return array_keys($keys) === $keys;
    }

    /**
     * Extract data from response based on type.
     *
     * @param  mixed  $data
     * @param  string  $type
     * @return mixed
     */
    protected function extractData($data, string $type)
    {
        if ($type === 'resource') {
            return $data->resolve();
        }

        if ($type === 'resource_collection') {
            return $data->resolve();
        }

        if ($type === 'paginated') {
            return $data->items();
        }

        return $data;
    }

    /**
     * Extract pagination metadata.
     *
     * @param  mixed  $data
     * @param  string  $type
     * @return array|null
     */
    protected function extractPagination($data, string $type): ?array
    {
        if (!config('gl-api-response-formatter.pagination_enabled', true)) {
            return null;
        }

        if ($type !== 'paginated' || !($data instanceof LengthAwarePaginator || $data instanceof Paginator)) {
            return null;
        }

        $pagination = [
            'current_page' => $data->currentPage(),
            'per_page' => $data->perPage(),
        ];

        if ($data instanceof LengthAwarePaginator) {
            $pagination['total'] = $data->total();
            $pagination['last_page'] = $data->lastPage();
            $pagination['from'] = $data->firstItem();
            $pagination['to'] = $data->lastItem();
        }

        return $pagination;
    }

    /**
     * Get the message for the response.
     *
     * @param  string|null  $message
     * @param  string  $responseType
     * @return string|null
     */
    protected function getMessage(?string $message, string $responseType): ?string
    {
        if (!config('gl-api-response-formatter.messages_enabled', true)) {
            return null;
        }

        if ($message !== null) {
            return $message;
        }

        if (!config('gl-api-response-formatter.auto_messages', true)) {
            return null;
        }

        return match ($responseType) {
            'single' => config('gl-api-response-formatter.message_single', 'Data fetched successfully.'),
            'collection' => config('gl-api-response-formatter.message_collection', 'Records fetched successfully.'),
            'paginated' => config('gl-api-response-formatter.message_paginated', 'Paginated results fetched successfully.'),
            'resource', 'resource_collection' => config('gl-api-response-formatter.message_collection', 'Records fetched successfully.'),
            default => config('gl-api-response-formatter.message_single', 'Data fetched successfully.'),
        };
    }

    /**
     * Determine error status code based on errors.
     *
     * @param  array|null  $errors
     * @return int
     */
    protected function determineErrorStatus(?array $errors): int
    {
        // If errors array is provided, likely validation error
        if ($errors !== null && !empty($errors)) {
            return config('gl-api-response-formatter.status_codes.validation', 422);
        }

        return config('gl-api-response-formatter.status_codes.error', 400);
    }
}

