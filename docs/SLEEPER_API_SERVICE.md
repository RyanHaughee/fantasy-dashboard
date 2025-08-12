# Sleeper API Service Documentation

## Overview

The `SleeperApiService` is a comprehensive Laravel service that provides a robust, cached interface to the Sleeper Fantasy Football API. It handles rate limiting, error handling, and intelligent caching to ensure reliable access to fantasy football data.

## Features

- **Rate Limiting**: Enforces 1000 calls per minute limit with request queuing
- **Intelligent Caching**: Configurable TTL with extended caching for players endpoint (24 hours)
- **Error Handling**: Comprehensive error handling for all HTTP status codes
- **Logging**: Detailed logging for requests, responses, and errors
- **Retry Logic**: Automatic retry for server errors (5xx status codes)
- **Cache Management**: Methods to clear specific cache types or all cache

## Configuration

The service can be configured through the `config/sleeper.php` file:

```php
return [
    'base_url' => env('SLEEPER_API_BASE_URL', 'https://api.sleeper.app/v1'),
    'rate_limit' => [
        'calls_per_minute' => env('SLEEPER_API_RATE_LIMIT', 1000),
        'enabled' => env('SLEEPER_API_RATE_LIMIT_ENABLED', true),
    ],
    'caching' => [
        'enabled' => env('SLEEPER_API_CACHING_ENABLED', true),
        'default_ttl' => env('SLEEPER_API_CACHE_TTL', 3600), // 1 hour
        'players_ttl' => env('SLEEPER_API_PLAYERS_CACHE_TTL', 86400), // 24 hours
    ],
    // ... more configuration options
];
```

## Usage

### Basic Usage

```php
use App\Services\SleeperApiService;

class FantasyController extends Controller
{
    public function __construct(
        private SleeperApiService $sleeperApi
    ) {}

    public function getUserLeagues(string $userId)
    {
        $leagues = $this->sleeperApi->getUserLeagues($userId);
        
        if (!$leagues) {
            return response()->json(['error' => 'No leagues found'], 404);
        }
        
        return response()->json(['leagues' => $leagues]);
    }
}
```

### Available Methods

#### User Management
- `getUserByUsername(string $username): ?array` - Get user by username
- `getUserById(string $userId): ?array` - Get user by user ID
- `getUserLeagues(string $userId): ?array` - Get user's leagues

#### League Management
- `getLeague(string $leagueId): ?array` - Get league information
- `getLeagueRosters(string $leagueId): ?array` - Get league rosters
- `getLeagueMatchups(string $leagueId, int $week = null): ?array` - Get league matchups
- `getLeagueTransactions(string $leagueId, int $round = null): ?array` - Get league transactions

#### Player Management
- `getAllPlayers(): ?array` - Get all NFL players (24-hour cache)
- `getPlayer(string $playerId): ?array` - Get specific player by ID

#### Cache Management
- `clearCache(string $type, string $id = null): bool` - Clear specific cache types
- `getCacheStats(): array` - Get cache and rate limit statistics

### Cache Types

The `clearCache` method supports the following types:

- `'user'` - Clear user-related cache (optionally with specific ID)
- `'league'` - Clear league-related cache (optionally with specific ID)
- `'players'` - Clear all players cache
- `'all'` - Clear all cache

## API Endpoints

The service is accessible through REST API endpoints:

```
GET  /api/sleeper/user/search?username={username}
GET  /api/sleeper/user/{userId}
GET  /api/sleeper/user/{userId}/leagues
GET  /api/sleeper/league/{leagueId}
GET  /api/sleeper/league/{leagueId}/rosters
GET  /api/sleeper/players
GET  /api/sleeper/player/{playerId}
GET  /api/sleeper/cache/stats
POST /api/sleeper/cache/clear
```

## Error Handling

The service handles errors gracefully:

- **404 Not Found**: Returns null, logs warning
- **429 Rate Limited**: Waits and retries, logs warning
- **5xx Server Errors**: Logs error, returns null
- **Network Exceptions**: Logs error, returns null

## Rate Limiting

The service automatically enforces the Sleeper API rate limit of 1000 calls per minute:

- Requests are queued and tracked
- When limit is reached, the service waits before proceeding
- Rate limit status is available through `getCacheStats()`

## Caching Strategy

- **Default TTL**: 1 hour for most endpoints
- **Players Endpoint**: 24 hours (as recommended by Sleeper API docs)
- **Cache Keys**: Prefixed with `sleeper_` for easy identification
- **Cache Store**: Uses Laravel's configured cache driver

## Testing

The service includes comprehensive tests covering:

- All API endpoints
- Error handling scenarios
- Rate limiting behavior
- Caching functionality
- Logging behavior

Run tests with:
```bash
php artisan test tests/Feature/SleeperApiServiceTest.php
```

## Best Practices

1. **Always check for null returns** - The service returns null on errors
2. **Use appropriate cache TTLs** - Players data changes less frequently
3. **Monitor rate limits** - Use `getCacheStats()` to track usage
4. **Handle errors gracefully** - The service logs errors, but you should handle null returns
5. **Clear cache when needed** - Use `clearCache()` for data that needs refreshing

## Troubleshooting

### Common Issues

1. **Rate Limit Exceeded**: Check `getCacheStats()` for queue size
2. **Cache Not Working**: Verify cache driver configuration
3. **API Errors**: Check Laravel logs for detailed error information

### Debug Information

Use the cache stats endpoint to debug issues:

```bash
curl http://localhost:8000/api/sleeper/cache/stats
```

This provides information about:
- Current rate limit queue size
- Last request time
- Cache key status

## Dependencies

- Laravel 12+
- PHP 8.2+
- HTTP Client (Laravel built-in)
- Cache Facade (Laravel built-in)
- Log Facade (Laravel built-in)

## Contributing

When adding new endpoints or features:

1. Add the method to `SleeperApiService`
2. Add corresponding controller method
3. Add route to `routes/web.php`
4. Add comprehensive tests
5. Update this documentation 