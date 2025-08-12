<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Player Model
 * 
 * Represents a player from the Sleeper API with comprehensive information
 * including personal details, team information, fantasy positions, and status.
 * 
 * @property string $player_id Primary identifier from Sleeper API
 * @property string|null $espn_id ESPN player identifier
 * @property string|null $yahoo_id Yahoo player identifier
 * @property string|null $rotowire_id Rotowire player identifier
 * @property string|null $fantasy_data_id Fantasy Data player identifier
 * @property string|null $sportradar_id Sportradar player identifier
 * @property string|null $gsis_id NFL GSIS identifier
 * @property string|null $swish_id Swish Analytics identifier
 * @property string|null $opta_id Opta identifier
 * @property string|null $pandascore_id Pandascore identifier
 * @property string|null $oddsjam_id Oddsjam identifier
 * @property string|null $rotoworld_id Rotoworld identifier
 * @property string|null $stats_id Stats identifier
 * @property string $full_name Player's full name
 * @property string|null $first_name Player's first name
 * @property string|null $last_name Player's last name
 * @property string|null $search_full_name Searchable full name
 * @property string|null $search_first_name Searchable first name
 * @property string|null $search_last_name Searchable last name
 * @property int|null $search_rank Search ranking
 * @property string|null $position Player's primary position (QB, RB, WR, TE, etc.)
 * @property array|null $fantasy_positions Array of fantasy football positions
 * @property string|null $team_abbr Team abbreviation (NE, KC, etc.)
 * @property string|null $team Full team name
 * @property string|null $number Jersey number
 * @property string|null $height Player height
 * @property int|null $weight Player weight in pounds
 * @property int|null $age Player age
 * @property int|null $years_exp Years of NFL experience
 * @property string|null $college College attended
 * @property string|null $high_school High school attended
 * @property string|null $birth_city Birth city
 * @property string|null $birth_state Birth state
 * @property string|null $birth_country Birth country
 * @property string|null $birth_date Birth date
 * @property bool $active Whether player is currently active
 * @property string|null $status Player status (Active, Injured, Out, etc.)
 * @property string|null $injury_status Injury status
 * @property string|null $injury_body_part Injured body part
 * @property string|null $injury_start_date When injury started
 * @property string|null $injury_notes Injury notes
 * @property string|null $practice_description Practice participation description
 * @property string|null $practice_participation Practice participation status
 * @property string|null $news_updated When news was last updated
 * @property string|null $competitions Competition information
 * @property string|null $hashtag Player hashtag
 * @property string|null $depth_chart_position Depth chart position
 * @property int|null $depth_chart_order Depth chart order
 * @property string|null $team_changed_at When team changed
 * @property string|null $sport Sport (nfl)
 * @property array|null $metadata Additional metadata
 * @property \Carbon\Carbon $created_at When record was created
 * @property \Carbon\Carbon $updated_at When record was last updated
 */
class Player extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'players';

    /**
     * The primary key for the model.
     */
    protected $primaryKey = 'player_id';

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'player_id',
        'espn_id',
        'yahoo_id',
        'rotowire_id',
        'fantasy_data_id',
        'sportradar_id',
        'gsis_id',
        'swish_id',
        'opta_id',
        'pandascore_id',
        'oddsjam_id',
        'rotoworld_id',
        'stats_id',
        'full_name',
        'first_name',
        'last_name',
        'search_full_name',
        'search_first_name',
        'search_last_name',
        'search_rank',
        'position',
        'fantasy_positions',
        'team_abbr',
        'team',
        'number',
        'height',
        'weight',
        'age',
        'years_exp',
        'college',
        'high_school',
        'birth_city',
        'birth_state',
        'birth_country',
        'birth_date',
        'active',
        'status',
        'injury_status',
        'injury_body_part',
        'injury_start_date',
        'injury_notes',
        'practice_description',
        'practice_participation',
        'news_updated',
        'competitions',
        'hashtag',
        'depth_chart_position',
        'depth_chart_order',
        'team_changed_at',
        'sport',
        'metadata',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'player_id' => 'string',
        'espn_id' => 'string',
        'yahoo_id' => 'string',
        'rotowire_id' => 'string',
        'fantasy_data_id' => 'string',
        'sportradar_id' => 'string',
        'gsis_id' => 'string',
        'swish_id' => 'string',
        'opta_id' => 'string',
        'pandascore_id' => 'string',
        'oddsjam_id' => 'string',
        'rotoworld_id' => 'string',
        'stats_id' => 'string',
        'full_name' => 'string',
        'first_name' => 'string',
        'last_name' => 'string',
        'search_full_name' => 'string',
        'search_first_name' => 'string',
        'search_last_name' => 'string',
        'search_rank' => 'integer',
        'position' => 'string',
        'fantasy_positions' => 'array',
        'team_abbr' => 'string',
        'team' => 'string',
        'number' => 'string',
        'height' => 'string',
        'weight' => 'integer',
        'age' => 'integer',
        'years_exp' => 'integer',
        'college' => 'string',
        'high_school' => 'string',
        'birth_city' => 'string',
        'birth_state' => 'string',
        'birth_country' => 'string',
        'birth_date' => 'string',
        'active' => 'boolean',
        'status' => 'string',
        'injury_status' => 'string',
        'injury_body_part' => 'string',
        'injury_start_date' => 'string',
        'injury_notes' => 'string',
        'practice_description' => 'string',
        'practice_participation' => 'string',
        'news_updated' => 'string',
        'competitions' => 'string',
        'hashtag' => 'string',
        'depth_chart_position' => 'string',
        'depth_chart_order' => 'integer',
        'team_changed_at' => 'string',
        'sport' => 'string',
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for arrays.
     */
    protected $hidden = [
        'metadata',
    ];

    /**
     * Get the rosters that include this player.
     */
    public function rosters(): BelongsToMany
    {
        return $this->belongsToMany(Roster::class, 'roster_players', 'player_id', 'roster_id')
                    ->withPivot('starter', 'roster_id')
                    ->withTimestamps();
    }

    /**
     * Get the leagues where this player is available.
     */
    public function leagues(): BelongsToMany
    {
        return $this->belongsToMany(League::class, 'league_players', 'player_id', 'league_id')
                    ->withTimestamps();
    }

    /**
     * Scope a query to only include active players.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to only include players by position.
     */
    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    /**
     * Scope a query to only include players by team.
     */
    public function scopeByTeam($query, $team)
    {
        return $query->where('team_abbr', $team);
    }

    /**
     * Scope a query to only include injured players.
     */
    public function scopeInjured($query)
    {
        return $query->where('injury_status', '!=', null)
                     ->orWhere('status', 'Out')
                     ->orWhere('status', 'Questionable')
                     ->orWhere('status', 'Doubtful');
    }

    /**
     * Get the player's display name.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->full_name ?: "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the player's fantasy positions as a string.
     */
    public function getFantasyPositionsStringAttribute(): string
    {
        if (!$this->fantasy_positions || !is_array($this->fantasy_positions)) {
            return $this->position ?: 'Unknown';
        }
        
        return implode(', ', $this->fantasy_positions);
    }

    /**
     * Check if the player is injured.
     */
    public function isInjured(): bool
    {
        return $this->injury_status !== null || 
               in_array($this->status, ['Out', 'Questionable', 'Doubtful']);
    }

    /**
     * Check if the player is available to play.
     */
    public function isAvailable(): bool
    {
        return $this->active && !$this->isInjured();
    }

    /**
     * Get the player's age in years.
     */
    public function getAgeInYearsAttribute(): ?int
    {
        if (!$this->birth_date) {
            return $this->age;
        }
        
        try {
            $birthDate = \Carbon\Carbon::parse($this->birth_date);
            return $birthDate->age;
        } catch (\Exception $e) {
            return $this->age;
        }
    }

    /**
     * Get the player's experience level.
     */
    public function getExperienceLevelAttribute(): string
    {
        if (!$this->years_exp) {
            return 'Unknown';
        }
        
        if ($this->years_exp === 0) {
            return 'Rookie';
        } elseif ($this->years_exp <= 3) {
            return 'Young';
        } elseif ($this->years_exp <= 7) {
            return 'Veteran';
        } else {
            return 'Experienced';
        }
    }
} 