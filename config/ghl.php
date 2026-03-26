<?php

return [
    /**
     * Enable or disable GHL integration
     */
    'enabled' => env('GHL_ENABLED', true),

    /**
     * GHL API Token (Bearer token for authentication)
     */
    'api_token' => env('GHL_API_TOKEN'),

    /**
     * GHL API Base URL
     */
    'api_url' => env('GHL_API_URL', 'https://rest.gohighlevel.com'),

    /**
     * GHL API Version
     */
    'api_version' => 'v1',

    /**
     * Caching configuration
     */
    'cache' => [
        /**
         * Cache custom fields for 24 hours (in seconds)
         */
        'custom_fields' => env('GHL_CACHE_CUSTOM_FIELDS', 86400),
    ],
];
