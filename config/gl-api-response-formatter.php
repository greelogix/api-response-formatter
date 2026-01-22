<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Response Format
    |--------------------------------------------------------------------------
    |
    | This option controls the default response format used by the package.
    | Available formats: 'custom', 'jsend', 'json_api'
    |
    */

    'format' => env('GL_API_RESPONSE_FORMATTER_FORMAT', 'custom'),

    /*
    |--------------------------------------------------------------------------
    | Messages Configuration
    |--------------------------------------------------------------------------
    |
    | Control whether messages are included in responses and if they should
    | be automatically generated based on response type.
    |
    */

    'messages_enabled' => env('GL_API_RESPONSE_FORMATTER_MESSAGES_ENABLED', true),

    'auto_messages' => env('GL_API_RESPONSE_FORMATTER_AUTO_MESSAGES', true),

    /*
    |--------------------------------------------------------------------------
    | Default Messages
    |--------------------------------------------------------------------------
    |
    | Default messages used when auto_messages is enabled and no custom
    | message is provided.
    |
    */

    'message_single' => env('GL_API_RESPONSE_FORMATTER_MESSAGE_SINGLE', 'Data fetched successfully.'),

    'message_collection' => env('GL_API_RESPONSE_FORMATTER_MESSAGE_COLLECTION', 'Records fetched successfully.'),

    'message_paginated' => env('GL_API_RESPONSE_FORMATTER_MESSAGE_PAGINATED', 'Paginated results fetched successfully.'),

    'message_error' => env('GL_API_RESPONSE_FORMATTER_MESSAGE_ERROR', 'Something went wrong.'),

    /*
    |--------------------------------------------------------------------------
    | Pagination Configuration
    |--------------------------------------------------------------------------
    |
    | Control pagination metadata inclusion in responses.
    |
    */

    'pagination_enabled' => env('GL_API_RESPONSE_FORMATTER_PAGINATION_ENABLED', true),

    'pagination_key' => env('GL_API_RESPONSE_FORMATTER_PAGINATION_KEY', 'pagination'),

    /*
    |--------------------------------------------------------------------------
    | Laravel Resource Support
    |--------------------------------------------------------------------------
    |
    | Enable automatic detection and formatting of Laravel API Resources.
    |
    */

    'resource_support' => env('GL_API_RESPONSE_FORMATTER_RESOURCE_SUPPORT', true),

    /*
    |--------------------------------------------------------------------------
    | Default Status Codes
    |--------------------------------------------------------------------------
    |
    | Default HTTP status codes used for different response types.
    | These can be overridden per response call.
    |
    */

    'status_codes' => [
        'success' => env('GL_API_RESPONSE_FORMATTER_STATUS_SUCCESS', 200),
        'created' => env('GL_API_RESPONSE_FORMATTER_STATUS_CREATED', 201),
        'error' => env('GL_API_RESPONSE_FORMATTER_STATUS_ERROR', 400),
        'validation' => env('GL_API_RESPONSE_FORMATTER_STATUS_VALIDATION', 422),
        'not_found' => env('GL_API_RESPONSE_FORMATTER_STATUS_NOT_FOUND', 404),
        'unauthorized' => env('GL_API_RESPONSE_FORMATTER_STATUS_UNAUTHORIZED', 401),
    ],

];

