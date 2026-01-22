<?php

namespace GreeLogix\ApiResponseFormatter\Formatters;

class JsonApiFormatter implements FormatterInterface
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
            'data' => $data,
        ];

        // Build meta object
        $metaData = [];

        if ($message !== null) {
            $metaData['message'] = $message;
        }

        if ($pagination !== null) {
            $metaData['pagination'] = $pagination;
        }

        if ($meta !== null) {
            $metaData = array_merge($metaData, $meta);
        }

        if (!empty($metaData)) {
            $response['meta'] = $metaData;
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
        $errorObjects = [];

        if ($message !== null) {
            $errorObjects[] = [
                'status' => '400',
                'title' => 'Error',
                'detail' => $message,
            ];
        }

        if ($errors !== null) {
            // Handle validation errors
            if (is_array($errors)) {
                foreach ($errors as $key => $error) {
                    $errorMessages = is_array($error) ? $error : [$error];
                    foreach ($errorMessages as $errorMessage) {
                        $errorObjects[] = [
                            'status' => '422',
                            'title' => 'Validation Error',
                            'detail' => $errorMessage,
                            'source' => [
                                'pointer' => "/data/attributes/{$key}",
                            ],
                        ];
                    }
                }
            }
        }

        return [
            'errors' => $errorObjects,
        ];
    }
}

