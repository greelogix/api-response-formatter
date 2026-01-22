<?php

namespace GreeLogix\ApiResponseFormatter\Formatters;

class JsendFormatter implements FormatterInterface
{
    /**
     * Format a successful response.
     *
     * @param  mixed  $data
     * @param  string|null  $message
     * @param  array|null  $meta
     * @param  array|null  $pagination
     * @return array
     */
    public function formatSuccess($data, ?string $message = null, ?array $meta = null, ?array $pagination = null): array
    {
        $response = [
            'status' => 'success',
        ];

        // Build data object
        $responseData = $data;

        // Add pagination to data if present
        if ($pagination !== null) {
            $responseData = is_array($responseData) ? $responseData : [];
            $responseData['pagination'] = $pagination;
        }

        // Add meta to data if present
        if ($meta !== null) {
            $responseData = is_array($responseData) ? $responseData : [];
            $responseData['meta'] = $meta;
        }

        $response['data'] = $responseData;

        // Add message if provided (JSend doesn't require it, but we support it)
        if ($message !== null) {
            $response['message'] = $message;
        }

        return $response;
    }

    /**
     * Format an error response.
     *
     * @param  string|null  $message
     * @param  array|null  $errors
     * @return array
     */
    public function formatError(?string $message = null, ?array $errors = null): array
    {
        $response = [
            'status' => 'fail',
        ];

        if ($message !== null) {
            $response['message'] = $message;
        }

        // In JSend, validation errors go in 'data'
        if ($errors !== null) {
            $response['data'] = $errors;
        }

        return $response;
    }

    /**
     * Format an error response with status 'error' (for 5xx errors).
     *
     * @param  string|null  $message
     * @param  array|null  $errors
     * @return array
     */
    public function formatServerError(?string $message = null, ?array $errors = null): array
    {
        $response = [
            'status' => 'error',
        ];

        if ($message !== null) {
            $response['message'] = $message;
        }

        if ($errors !== null) {
            $response['data'] = $errors;
        }

        return $response;
    }
}

