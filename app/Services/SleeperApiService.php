<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\RequestException;
use Exception;

class SleeperApiService
{
    private const BASE_URL = 'https://api.sleeper.app/v1';
    private const RATE_LIMIT = 1000; // calls per minute
    private const CACHE_TTL = 3600; // 1 hour default cache TTL
    private const PLAYERS_CACHE_TTL = 86400; // 24 hours for players endpoint
    
    private array $rateLimitQueue = [];
    private int $lastRequestTime = 0;
    
    /**
     * Get user information by username
     */
    public function getUserByUsername(string $username): ?array
    {
        $cacheKey = "sleeper_user_{$username}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($username) {
            try {
                $response = $this->makeRequest("GET", "/user/{$username}");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch user by username: {$username}", [
                    'error' => $e->getMessage(),
                    'username' => $username
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get user information by user ID
     */
    public function getUserById(string $userId): ?array
    {
        $cacheKey = "sleeper_user_id_{$userId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($userId) {
            try {
                $response = $this->makeRequest("GET", "/user/{$userId}");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch user by ID: {$userId}", [
                    'error' => $e->getMessage(),
                    'user_id' => $userId
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get user's leagues
     */
    public function getUserLeagues(string $userId): ?array
    {
        $cacheKey = "sleeper_user_leagues_{$userId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($userId) {
            try {
                $response = $this->makeRequest("GET", "/user/{$userId}/leagues");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch user leagues: {$userId}", [
                    'error' => $e->getMessage(),
                    'user_id' => $userId
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get league information
     */
    public function getLeague(string $leagueId): ?array
    {
        $cacheKey = "sleeper_league_{$leagueId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($leagueId) {
            try {
                $response = $this->makeRequest("GET", "/league/{$leagueId}");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch league: {$leagueId}", [
                    'error' => $e->getMessage(),
                    'league_id' => $leagueId
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get league rosters
     */
    public function getLeagueRosters(string $leagueId): ?array
    {
        $cacheKey = "sleeper_league_rosters_{$leagueId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($leagueId) {
            try {
                $response = $this->makeRequest("GET", "/league/{$leagueId}/rosters");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch league rosters: {$leagueId}", [
                    'error' => $e->getMessage(),
                    'league_id' => $leagueId
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get all players (with extended caching as per Sleeper API docs)
     */
    public function getAllPlayers(): ?array
    {
        $cacheKey = "sleeper_players_all";
        
        return Cache::remember($cacheKey, self::PLAYERS_CACHE_TTL, function () {
            try {
                $response = $this->makeRequest("GET", "/players/nfl");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch all players", [
                    'error' => $e->getMessage()
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get specific player by ID
     */
    public function getPlayer(string $playerId): ?array
    {
        $cacheKey = "sleeper_player_{$playerId}";
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($playerId) {
            try {
                $response = $this->makeRequest("GET", "/players/nfl/{$playerId}");
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch player: {$playerId}", [
                    'error' => $e->getMessage(),
                    'player_id' => $playerId
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get league matchups
     */
    public function getLeagueMatchups(string $leagueId, int $week = null): ?array
    {
        $cacheKey = "sleeper_league_matchups_{$leagueId}_" . ($week ?? 'all');
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($leagueId, $week) {
            try {
                $endpoint = "/league/{$leagueId}/matchups";
                if ($week !== null) {
                    $endpoint .= "/{$week}";
                }
                
                $response = $this->makeRequest("GET", $endpoint);
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch league matchups: {$leagueId}", [
                    'error' => $e->getMessage(),
                    'league_id' => $leagueId,
                    'week' => $week
                ]);
                return null;
            }
        });
    }
    
    /**
     * Get league transactions
     */
    public function getLeagueTransactions(string $leagueId, int $round = null): ?array
    {
        $cacheKey = "sleeper_league_transactions_{$leagueId}_" . ($round ?? 'all');
        
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($leagueId, $round) {
            try {
                $endpoint = "/league/{$leagueId}/transactions";
                if ($round !== null) {
                    $endpoint .= "/{$round}";
                }
                
                $response = $this->makeRequest("GET", $endpoint);
                return $response->json();
            } catch (Exception $e) {
                Log::error("Failed to fetch league transactions: {$leagueId}", [
                    'error' => $e->getMessage(),
                    'league_id' => $leagueId,
                    'round' => $round
                ]);
                return null;
            }
        });
    }
    
    /**
     * Make HTTP request with rate limiting and error handling
     */
    private function makeRequest(string $method, string $endpoint, array $data = []): Response
    {
        $this->enforceRateLimit();
        
        $url = self::BASE_URL . $endpoint;
        $this->lastRequestTime = time();
        
        try {
            $response = Http::timeout(30)
                ->retry(3, 1000, function ($exception) {
                    return $exception instanceof RequestException && $exception->response->status() >= 500;
                })
                ->withHeaders([
                    'User-Agent' => 'Fantasy-Dashboard/1.0',
                    'Accept' => 'application/json',
                ])
                ->send($method, $url, $data);
            
            $this->logRequest($method, $endpoint, $response);
            
            if ($response->failed()) {
                $this->handleFailedResponse($response, $endpoint);
            }
            
            return $response;
            
        } catch (Exception $e) {
            Log::error("Sleeper API request failed", [
                'method' => $method,
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'url' => $url
            ]);
            throw $e;
        }
    }
    
    /**
     * Enforce rate limiting (1000 calls per minute)
     */
    private function enforceRateLimit(): void
    {
        $currentTime = time();
        $minuteAgo = $currentTime - 60;
        
        // Clean old requests from queue
        $this->rateLimitQueue = array_filter($this->rateLimitQueue, function ($time) use ($minuteAgo) {
            return $time > $minuteAgo;
        });
        
        // Check if we're at the rate limit
        if (count($this->rateLimitQueue) >= self::RATE_LIMIT) {
            $oldestRequest = min($this->rateLimitQueue);
            $waitTime = 60 - ($currentTime - $oldestRequest);
            
            if ($waitTime > 0) {
                Log::warning("Rate limit reached, waiting {$waitTime} seconds", [
                    'rate_limit' => self::RATE_LIMIT,
                    'current_requests' => count($this->rateLimitQueue)
                ]);
                sleep($waitTime);
            }
        }
        
        // Add current request to queue
        $this->rateLimitQueue[] = $currentTime;
    }
    
    /**
     * Handle failed API responses
     */
    private function handleFailedResponse(Response $response, string $endpoint): void
    {
        $statusCode = $response->status();
        $body = $response->body();
        
        switch ($statusCode) {
            case 404:
                Log::warning("Sleeper API endpoint not found", [
                    'endpoint' => $endpoint,
                    'status' => $statusCode
                ]);
                break;
                
            case 429:
                Log::warning("Sleeper API rate limit exceeded", [
                    'endpoint' => $endpoint,
                    'status' => $statusCode,
                    'retry_after' => $response->header('Retry-After')
                ]);
                // Wait before retrying
                sleep(60);
                break;
                
            case 500:
            case 502:
            case 503:
                Log::error("Sleeper API server error", [
                    'endpoint' => $endpoint,
                    'status' => $statusCode,
                    'body' => $body
                ]);
                break;
                
            default:
                Log::error("Sleeper API request failed", [
                    'endpoint' => $endpoint,
                    'status' => $statusCode,
                    'body' => $body
                ]);
                break;
        }
    }
    
    /**
     * Log successful API requests
     */
    private function logRequest(string $method, string $endpoint, Response $response): void
    {
        Log::info("Sleeper API request successful", [
            'method' => $method,
            'endpoint' => $endpoint,
            'status' => $response->status(),
            'response_time' => $response->handlerStats()['total_time'] ?? null
        ]);
    }
    
    /**
     * Clear cache for specific data types
     */
    public function clearCache(string $type, string $id = null): bool
    {
        switch ($type) {
            case 'user':
                if ($id) {
                    Cache::forget("sleeper_user_{$id}");
                    Cache::forget("sleeper_user_id_{$id}");
                } else {
                    Cache::flush();
                }
                break;
                
            case 'league':
                if ($id) {
                    Cache::forget("sleeper_league_{$id}");
                    Cache::forget("sleeper_league_rosters_{$id}");
                    Cache::forget("sleeper_league_matchups_{$id}_all");
                    Cache::forget("sleeper_league_transactions_{$id}_all");
                }
                break;
                
            case 'players':
                Cache::forget("sleeper_players_all");
                break;
                
            case 'all':
                Cache::flush();
                break;
        }
        
        return true;
    }
    
    /**
     * Get cache statistics
     */
    public function getCacheStats(): array
    {
        return [
            'rate_limit_queue_size' => count($this->rateLimitQueue),
            'last_request_time' => $this->lastRequestTime,
            'cache_keys' => [
                'users' => Cache::has('sleeper_user_') ? 'cached' : 'not_cached',
                'leagues' => Cache::has('sleeper_league_') ? 'cached' : 'not_cached',
                'players' => Cache::has('sleeper_players_all') ? 'cached' : 'not_cached',
            ]
        ];
    }
} 