<?php

namespace App\Http\Controllers;

use App\Services\SleeperApiService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SleeperApiController extends Controller
{
    public function __construct(
        private SleeperApiService $sleeperApi
    ) {}

    /**
     * Get user by username
     */
    public function getUserByUsername(Request $request): JsonResponse
    {
        $request->validate([
            'username' => 'required|string|max:255'
        ]);

        try {
            $user = $this->sleeperApi->getUserByUsername($request->username);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $user
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching user by username', [
                'username' => $request->username,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching user data'
            ], 500);
        }
    }

    /**
     * Get user by ID
     */
    public function getUserById(Request $request, string $userId): JsonResponse
    {
        try {
            $user = $this->sleeperApi->getUserById($userId);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $user
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching user by ID', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching user data'
            ], 500);
        }
    }

    /**
     * Get user leagues
     */
    public function getUserLeagues(Request $request, string $userId): JsonResponse
    {
        try {
            $leagues = $this->sleeperApi->getUserLeagues($userId);
            
            if (!$leagues) {
                return response()->json([
                    'success' => false,
                    'message' => 'No leagues found for user'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $leagues
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching user leagues', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching league data'
            ], 500);
        }
    }

    /**
     * Get league information
     */
    public function getLeague(Request $request, string $leagueId): JsonResponse
    {
        try {
            $league = $this->sleeperApi->getLeague($leagueId);
            
            if (!$league) {
                return response()->json([
                    'success' => false,
                    'message' => 'League not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $league
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching league', [
                'league_id' => $leagueId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching league data'
            ], 500);
        }
    }

    /**
     * Get league rosters
     */
    public function getLeagueRosters(Request $request, string $leagueId): JsonResponse
    {
        try {
            $rosters = $this->sleeperApi->getLeagueRosters($leagueId);
            
            if (!$rosters) {
                return response()->json([
                    'success' => false,
                    'message' => 'No rosters found for league'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $rosters
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching league rosters', [
                'league_id' => $leagueId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching roster data'
            ], 500);
        }
    }

    /**
     * Get all players
     */
    public function getAllPlayers(Request $request): JsonResponse
    {
        try {
            $players = $this->sleeperApi->getAllPlayers();
            
            if (!$players) {
                return response()->json([
                    'success' => false,
                    'message' => 'No players found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $players,
                'count' => count($players)
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching all players', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching player data'
            ], 500);
        }
    }

    /**
     * Get specific player
     */
    public function getPlayer(Request $request, string $playerId): JsonResponse
    {
        try {
            $player = $this->sleeperApi->getPlayer($playerId);
            
            if (!$player) {
                return response()->json([
                    'success' => false,
                    'message' => 'Player not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $player
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching player', [
                'player_id' => $playerId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching player data'
            ], 500);
        }
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats(Request $request): JsonResponse
    {
        try {
            $stats = $this->sleeperApi->getCacheStats();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching cache stats', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching cache statistics'
            ], 500);
        }
    }

    /**
     * Clear cache
     */
    public function clearCache(Request $request): JsonResponse
    {
        $request->validate([
            'type' => 'required|string|in:user,league,players,all',
            'id' => 'nullable|string'
        ]);

        try {
            $result = $this->sleeperApi->clearCache($request->type, $request->id);

            return response()->json([
                'success' => true,
                'message' => 'Cache cleared successfully',
                'data' => [
                    'type' => $request->type,
                    'id' => $request->id,
                    'result' => $result
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error clearing cache', [
                'type' => $request->type,
                'id' => $request->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while clearing cache'
            ], 500);
        }
    }
} 