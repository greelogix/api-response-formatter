<?php

namespace GreeLogix\ApiResponseFormatter\Exceptions;

use Exception;
use GreeLogix\ApiResponseFormatter\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiException extends Exception
{
    /**
     * The errors array for validation errors.
     *
     * @var array|null
     */
    protected ?array $errors;

    /**
     * The HTTP status code.
     *
     * @var int
     */
    protected int $statusCode;

    /**
     * Create a new API exception instance.
     *
     * @param  string  $message
     * @param  int  $statusCode
     * @param  array|null  $errors
     * @param  \Throwable|null  $previous
     */
    public function __construct(
        string $message = '',
        int $statusCode = 400,
        ?array $errors = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->statusCode = $statusCode;
        $this->errors = $errors;
    }

    /**
     * Render the exception as an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function render(Request $request): JsonResponse
    {
        return ApiResponse::error($this->message, $this->errors, $this->statusCode);
    }

    /**
     * Get the errors array.
     *
     * @return array|null
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * Get the HTTP status code.
     *
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}

