<?php

namespace GreeLogix\ApiResponseFormatter\Formatters;

class CustomFormatter implements FormatterInterface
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
            'success' => true,
        ];

        if ($message !== null) {
            $response['message'] = $message;
        }

        $response['data'] = $data;

        if ($pagination !== null) {
            $response['pagination'] = $pagination;
        }

        if ($meta !== null) {
            $response['meta'] = $meta;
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
            'success' => false,
        ];

        if ($message !== null) {
            $response['message'] = $message;
        }

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return $response;
    }
}

