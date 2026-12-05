<?php

return [
    'title' => 'TaskApp API',
    'description' => 'API reference for TaskApp task management.',
    'base_url' => env('SCRIBE_BASE_URL', ''),
    'database_connections_to_transact' => [],
    'routes' => [
        [
            'match' => [
                'domains' => ['*'],
                'prefixes' => ['api/v1/*'],
                'versions' => ['v1'],
            ],
            'include' => [],
            'exclude' => ['api/v1/docs'],
            'apply' => [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'response_calls' => [
                    'methods' => [],
                ],
            ],
        ],
    ],
    'type' => 'laravel',
    'laravel' => [
        'add_routes' => true,
        'docs_url' => '/api/v1/scribe',
        'middleware' => [],
    ],
];