<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sleeper API Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for the Sleeper API integration.
    | These settings control rate limiting, caching, and API behavior.
    |
    */

    'base_url' => env('SLEEPER_API_BASE_URL', 'https://api.sleeper.app/v1'),

    'rate_limit' => [
        'calls_per_minute' => env('SLEEPER_API_RATE_LIMIT', 1000),
        'enabled' => env('SLEEPER_API_RATE_LIMIT_ENABLED', true),
    ],

    'caching' => [
        'enabled' => env('SLEEPER_API_CACHING_ENABLED', true),
        'default_ttl' => env('SLEEPER_API_CACHE_TTL', 3600), // 1 hour
        'players_ttl' => env('SLEEPER_API_PLAYERS_CACHE_TTL', 86400), // 24 hours
        'store' => env('SLEEPER_API_CACHE_STORE', 'database'),
    ],

    'timeout' => [
        'request' => env('SLEEPER_API_TIMEOUT', 30),
        'retry_attempts' => env('SLEEPER_API_RETRY_ATTEMPTS', 3),
        'retry_delay' => env('SLEEPER_API_RETRY_DELAY', 1000),
    ],

    'logging' => [
        'enabled' => env('SLEEPER_API_LOGGING_ENABLED', true),
        'level' => env('SLEEPER_API_LOG_LEVEL', 'info'),
        'log_requests' => env('SLEEPER_API_LOG_REQUESTS', true),
        'log_errors' => env('SLEEPER_API_LOG_ERRORS', true),
    ],

    'user_agent' => env('SLEEPER_API_USER_AGENT', 'Fantasy-Dashboard/1.0'),

]; 