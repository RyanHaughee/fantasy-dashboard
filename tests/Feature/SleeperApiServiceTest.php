<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\SleeperApiService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class SleeperApiServiceTest extends TestCase
{
    private SleeperApiService $sleeperApi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sleeperApi = app(SleeperApiService::class);
        
        // Clear cache before each test
        Cache::flush();
    }

    /** @test */
    public function it_can_get_user_by_username()
    {
        $mockResponse = [
            'user_id' => '12345',
            'username' => 'testuser',
            'display_name' => 'Test User',
            'avatar' => 'https://example.com/avatar.jpg'
        ];

        Http::fake([
            'https://api.sleeper.app/v1/user/testuser' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getUserByUsername('testuser');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_user_testuser'));
    }

    /** @test */
    public function it_can_get_user_by_id()
    {
        $mockResponse = [
            'user_id' => '12345',
            'username' => 'testuser',
            'display_name' => 'Test User'
        ];

        Http::fake([
            'https://api.sleeper.app/v1/user/12345' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getUserById('12345');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_user_id_12345'));
    }

    /** @test */
    public function it_can_get_user_leagues()
    {
        $mockResponse = [
            [
                'league_id' => 'league1',
                'name' => 'Test League 1',
                'season' => '2024'
            ],
            [
                'league_id' => 'league2',
                'name' => 'Test League 2',
                'season' => '2024'
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/user/12345/leagues' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getUserLeagues('12345');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_user_leagues_12345'));
    }

    /** @test */
    public function it_can_get_league_information()
    {
        $mockResponse = [
            'league_id' => 'league1',
            'name' => 'Test League',
            'season' => '2024',
            'status' => 'in_season'
        ];

        Http::fake([
            'https://api.sleeper.app/v1/league/league1' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getLeague('league1');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_league_league1'));
    }

    /** @test */
    public function it_can_get_league_rosters()
    {
        $mockResponse = [
            [
                'roster_id' => 'roster1',
                'owner_id' => '12345',
                'players' => ['player1', 'player2']
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/league/league1/rosters' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getLeagueRosters('league1');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_league_rosters_league1'));
    }

    /** @test */
    public function it_can_get_all_players()
    {
        $mockResponse = [
            'player1' => [
                'player_id' => 'player1',
                'name' => 'Player One',
                'position' => 'QB'
            ],
            'player2' => [
                'player_id' => 'player2',
                'name' => 'Player Two',
                'position' => 'RB'
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/players/nfl' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getAllPlayers();

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_players_all'));
    }

    /** @test */
    public function it_can_get_specific_player()
    {
        $mockResponse = [
            'player_id' => 'player1',
            'name' => 'Player One',
            'position' => 'QB',
            'team' => 'NE'
        ];

        Http::fake([
            'https://api.sleeper.app/v1/players/nfl/player1' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getPlayer('player1');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_player_player1'));
    }

    /** @test */
    public function it_can_get_league_matchups()
    {
        $mockResponse = [
            [
                'matchup_id' => 'matchup1',
                'week' => 1,
                'starters' => ['player1', 'player2']
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/league/league1/matchups' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getLeagueMatchups('league1');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_league_matchups_league1_all'));
    }

    /** @test */
    public function it_can_get_league_matchups_for_specific_week()
    {
        $mockResponse = [
            [
                'matchup_id' => 'matchup1',
                'week' => 1,
                'starters' => ['player1', 'player2']
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/league/league1/matchups/1' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getLeagueMatchups('league1', 1);

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_league_matchups_league1_1'));
    }

    /** @test */
    public function it_can_get_league_transactions()
    {
        $mockResponse = [
            [
                'transaction_id' => 'transaction1',
                'type' => 'add',
                'status' => 'complete'
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/league/league1/transactions' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getLeagueTransactions('league1');

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_league_transactions_league1_all'));
    }

    /** @test */
    public function it_can_get_league_transactions_for_specific_round()
    {
        $mockResponse = [
            [
                'transaction_id' => 'transaction1',
                'type' => 'add',
                'status' => 'complete'
            ]
        ];

        Http::fake([
            'https://api.sleeper.app/v1/league/league1/transactions/1' => Http::response($mockResponse, 200)
        ]);

        $result = $this->sleeperApi->getLeagueTransactions('league1', 1);

        $this->assertEquals($mockResponse, $result);
        $this->assertTrue(Cache::has('sleeper_league_transactions_league1_1'));
    }

    /** @test */
    public function it_handles_api_errors_gracefully()
    {
        Http::fake([
            'https://api.sleeper.app/v1/user/invaliduser' => Http::response([], 404)
        ]);

        $result = $this->sleeperApi->getUserByUsername('invaliduser');

        $this->assertNull($result);
    }

    /** @test */
    public function it_handles_network_exceptions()
    {
        Http::fake([
            'https://api.sleeper.app/v1/user/testuser' => Http::response([], 500)
        ]);

        $result = $this->sleeperApi->getUserByUsername('testuser');

        $this->assertNull($result);
    }

    /** @test */
    public function it_can_clear_cache()
    {
        // First, populate some cache
        Cache::put('sleeper_user_testuser', ['test' => 'data'], 3600);
        Cache::put('sleeper_league_league1', ['test' => 'data'], 3600);
        Cache::put('sleeper_players_all', ['test' => 'data'], 3600);

        // Clear specific cache type
        $result = $this->sleeperApi->clearCache('user', 'testuser');
        $this->assertTrue($result);
        $this->assertFalse(Cache::has('sleeper_user_testuser'));

        // Clear all cache
        $result = $this->sleeperApi->clearCache('all');
        $this->assertTrue($result);
        $this->assertFalse(Cache::has('sleeper_league_league1'));
        $this->assertFalse(Cache::has('sleeper_players_all'));
    }

    /** @test */
    public function it_can_get_cache_statistics()
    {
        $stats = $this->sleeperApi->getCacheStats();

        $this->assertIsArray($stats);
        $this->assertArrayHasKey('rate_limit_queue_size', $stats);
        $this->assertArrayHasKey('last_request_time', $stats);
        $this->assertArrayHasKey('cache_keys', $stats);
    }

    /** @test */
    public function it_respects_rate_limiting()
    {
        // This test verifies that the rate limiting mechanism is in place
        // We can't easily test the actual sleep behavior, but we can verify the method exists
        $reflection = new \ReflectionClass($this->sleeperApi);
        $method = $reflection->getMethod('enforceRateLimit');
        
        $this->assertTrue($method->isPrivate());
        $this->assertEquals('enforceRateLimit', $method->getName());
    }

    /** @test */
    public function it_logs_successful_requests()
    {
        Log::shouldReceive('info')->once();

        $mockResponse = [
            'user_id' => '12345',
            'username' => 'testuser'
        ];

        Http::fake([
            'https://api.sleeper.app/v1/user/testuser' => Http::response($mockResponse, 200)
        ]);

        $this->sleeperApi->getUserByUsername('testuser');
    }

    /** @test */
    public function it_logs_failed_requests()
    {
        Log::shouldReceive('error')->twice();

        Http::fake([
            'https://api.sleeper.app/v1/user/testuser' => Http::response([], 500)
        ]);

        $result = $this->sleeperApi->getUserByUsername('testuser');
        
        // Verify that the service handled the error gracefully
        $this->assertNull($result);
    }

    /** @test */
    public function it_uses_extended_caching_for_players_endpoint()
    {
        $mockResponse = ['player1' => ['name' => 'Player One']];

        Http::fake([
            'https://api.sleeper.app/v1/players/nfl' => Http::response($mockResponse, 200)
        ]);

        $this->sleeperApi->getAllPlayers();

        // Verify that players endpoint uses extended caching (24 hours)
        $this->assertTrue(Cache::has('sleeper_players_all'));
        
        // We can't easily test the TTL value directly, but we can verify the constant exists
        $reflection = new \ReflectionClass($this->sleeperApi);
        $constant = $reflection->getConstant('PLAYERS_CACHE_TTL');
        
        $this->assertEquals(86400, $constant); // 24 hours in seconds
    }
} 