<?php

namespace GreeLogix\ApiResponseFormatter\Formatters;

interface FormatterInterface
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
    public function formatSuccess($data, ?string $message = null, ?array $meta = null, ?array $pagination = null): array;

    /**
     * Format an error response.
     *
     * @param  string|null  $message
     * @param  array|null  $errors
     * @return array
     */
    public function formatError(?string $message = null, ?array $errors = null): array;
}

