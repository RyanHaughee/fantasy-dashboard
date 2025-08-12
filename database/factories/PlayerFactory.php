<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Player>
 */
class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $positions = ['QB', 'RB', 'WR', 'TE', 'K', 'DEF'];
        $teams = ['NE', 'KC', 'BUF', 'MIA', 'NYJ', 'CIN', 'BAL', 'PIT', 'CLE', 'HOU', 'IND', 'JAX', 'TEN', 'DEN', 'LV', 'LAC', 'LAR', 'ARI', 'SF', 'SEA', 'GB', 'MIN', 'CHI', 'DET', 'NO', 'TB', 'ATL', 'CAR', 'DAL', 'NYG', 'PHI', 'WAS'];
        $colleges = ['Alabama', 'Ohio State', 'Michigan', 'Georgia', 'Clemson', 'LSU', 'Oklahoma', 'Texas', 'USC', 'Notre Dame', 'Penn State', 'Florida', 'Auburn', 'Miami', 'Florida State', 'Oregon', 'Washington', 'Stanford', 'UCLA', 'Wisconsin'];
        
        $firstName = $this->faker->firstNameMale();
        $lastName = $this->faker->lastName();
        $position = $this->faker->randomElement($positions);
        $team = $this->faker->randomElement($teams);
        $age = $this->faker->numberBetween(21, 35);
        $yearsExp = $this->faker->numberBetween(0, 15);
        
        return [
            'player_id' => $this->faker->unique()->regexify('[A-Z0-9]{8}'),
            'espn_id' => $this->faker->optional(0.8)->numerify('########'),
            'yahoo_id' => $this->faker->optional(0.7)->numerify('########'),
            'rotowire_id' => $this->faker->optional(0.6)->numerify('########'),
            'fantasy_data_id' => $this->faker->optional(0.5)->numerify('########'),
            'sportradar_id' => $this->faker->optional(0.4)->numerify('########'),
            'gsis_id' => $this->faker->optional(0.9)->numerify('########'),
            'swish_id' => $this->faker->optional(0.3)->numerify('########'),
            'opta_id' => $this->faker->optional(0.2)->numerify('########'),
            'pandascore_id' => $this->faker->optional(0.2)->numerify('########'),
            'oddsjam_id' => $this->faker->optional(0.1)->numerify('########'),
            'rotoworld_id' => $this->faker->optional(0.6)->numerify('########'),
            'stats_id' => $this->faker->optional(0.8)->numerify('########'),
            
            'full_name' => "{$firstName} {$lastName}",
            'first_name' => $firstName,
            'last_name' => $lastName,
            'search_full_name' => "{$firstName} {$lastName}",
            'search_first_name' => $firstName,
            'search_last_name' => $lastName,
            'search_rank' => $this->faker->optional(0.7)->numberBetween(1, 1000),
            
            'position' => $position,
            'fantasy_positions' => [$position],
            'team_abbr' => $team,
            'team' => $this->getTeamName($team),
            'number' => $this->faker->numberBetween(1, 99),
            
            'height' => $this->faker->randomElement(['5\'10"', '5\'11"', '6\'0"', '6\'1"', '6\'2"', '6\'3"', '6\'4"', '6\'5"', '6\'6"', '6\'7"']),
            'weight' => $this->faker->numberBetween(180, 320),
            'age' => $age,
            'years_exp' => $yearsExp,
            
            'college' => $this->faker->randomElement($colleges),
            'high_school' => $this->faker->optional(0.8)->city . ' High School',
            'birth_city' => $this->faker->optional(0.9)->city,
            'birth_state' => $this->faker->optional(0.9)->state,
            'birth_country' => $this->faker->optional(0.95)->randomElement(['USA', 'Canada']),
            'birth_date' => $this->faker->optional(0.9)->dateTimeBetween("-{$age} years", "-{$age} years")?->format('Y-m-d'),
            
            'active' => $this->faker->boolean(90),
            'status' => $this->faker->randomElement(['Active', 'Inactive', 'IR', 'PUP', 'Suspended']),
            'injury_status' => $this->faker->optional(0.15)->randomElement(['Questionable', 'Doubtful', 'Out']),
            'injury_body_part' => $this->faker->optional(0.1)->randomElement(['Knee', 'Ankle', 'Shoulder', 'Hamstring', 'Concussion']),
            'injury_start_date' => $this->faker->optional(0.1)->dateTimeBetween('-2 months', 'now')?->format('Y-m-d'),
            'injury_notes' => $this->faker->optional(0.1)->sentence(),
            
            'practice_description' => $this->faker->optional(0.3)->sentence(),
            'practice_participation' => $this->faker->optional(0.3)->randomElement(['Full', 'Limited', 'DNP']),
            'news_updated' => $this->faker->optional(0.4)->dateTimeBetween('-1 week', 'now')?->format('Y-m-d H:i:s'),
            
            'competitions' => $this->faker->optional(0.2)->word(),
            'hashtag' => $this->faker->optional(0.3)->word(),
            'depth_chart_position' => $this->faker->optional(0.6)->randomElement(['QB1', 'QB2', 'RB1', 'RB2', 'WR1', 'WR2', 'TE1', 'TE2']),
            'depth_chart_order' => $this->faker->optional(0.6)->numberBetween(1, 5),
            'team_changed_at' => $this->faker->optional(0.1)->dateTimeBetween('-2 years', 'now')?->format('Y-m-d H:i:s'),
            'sport' => 'nfl',
            'metadata' => $this->faker->optional(0.2)->randomElements(['rookie', 'veteran', 'pro_bowl', 'all_pro'], $this->faker->numberBetween(0, 2)),
        ];
    }

    /**
     * Indicate that the player is a quarterback.
     */
    public function quarterback(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'QB',
            'fantasy_positions' => ['QB'],
            'weight' => $this->faker->numberBetween(190, 250),
            'height' => $this->faker->randomElement(['6\'0"', '6\'1"', '6\'2"', '6\'3"', '6\'4"', '6\'5"', '6\'6"']),
        ]);
    }

    /**
     * Indicate that the player is a running back.
     */
    public function runningBack(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'RB',
            'fantasy_positions' => ['RB'],
            'weight' => $this->faker->numberBetween(200, 230),
            'height' => $this->faker->randomElement(['5\'9"', '5\'10"', '5\'11"', '6\'0"', '6\'1"', '6\'2"']),
        ]);
    }

    /**
     * Indicate that the player is a wide receiver.
     */
    public function wideReceiver(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'WR',
            'fantasy_positions' => ['WR'],
            'weight' => $this->faker->numberBetween(180, 220),
            'height' => $this->faker->randomElement(['5\'9"', '5\'10"', '5\'11"', '6\'0"', '6\'1"', '6\'2"', '6\'3"', '6\'4"', '6\'5"']),
        ]);
    }

    /**
     * Indicate that the player is a tight end.
     */
    public function tightEnd(): static
    {
        return $this->state(fn (array $attributes) => [
            'position' => 'TE',
            'fantasy_positions' => ['TE'],
            'weight' => $this->faker->numberBetween(230, 270),
            'height' => $this->faker->randomElement(['6\'2"', '6\'3"', '6\'4"', '6\'5"', '6\'6"', '6\'7"']),
        ]);
    }

    /**
     * Indicate that the player is injured.
     */
    public function injured(): static
    {
        return $this->state(fn (array $attributes) => [
            'injury_status' => $this->faker->randomElement(['Questionable', 'Doubtful', 'Out']),
            'injury_body_part' => $this->faker->randomElement(['Knee', 'Ankle', 'Shoulder', 'Hamstring', 'Concussion']),
            'injury_start_date' => $this->faker->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'injury_notes' => $this->faker->sentence(),
        ]);
    }

    /**
     * Indicate that the player is a rookie.
     */
    public function rookie(): static
    {
        return $this->state(fn (array $attributes) => [
            'years_exp' => 0,
            'age' => $this->faker->numberBetween(21, 23),
            'metadata' => ['rookie'],
        ]);
    }

    /**
     * Indicate that the player is a veteran.
     */
    public function veteran(): static
    {
        return $this->state(fn (array $array) => [
            'years_exp' => $this->faker->numberBetween(8, 15),
            'age' => $this->faker->numberBetween(28, 35),
            'metadata' => ['veteran'],
        ]);
    }

    /**
     * Get the full team name from abbreviation.
     */
    private function getTeamName(string $abbr): string
    {
        $teams = [
            'NE' => 'New England Patriots', 'KC' => 'Kansas City Chiefs', 'BUF' => 'Buffalo Bills',
            'MIA' => 'Miami Dolphins', 'NYJ' => 'New York Jets', 'CIN' => 'Cincinnati Bengals',
            'BAL' => 'Baltimore Ravens', 'PIT' => 'Pittsburgh Steelers', 'CLE' => 'Cleveland Browns',
            'HOU' => 'Houston Texans', 'IND' => 'Indianapolis Colts', 'JAX' => 'Jacksonville Jaguars',
            'TEN' => 'Tennessee Titans', 'DEN' => 'Denver Broncos', 'LV' => 'Las Vegas Raiders',
            'LAC' => 'Los Angeles Chargers', 'LAR' => 'Los Angeles Rams', 'ARI' => 'Arizona Cardinals',
            'SF' => 'San Francisco 49ers', 'SEA' => 'Seattle Seahawks', 'GB' => 'Green Bay Packers',
            'MIN' => 'Minnesota Vikings', 'CHI' => 'Chicago Bears', 'DET' => 'Detroit Lions',
            'NO' => 'New Orleans Saints', 'TB' => 'Tampa Bay Buccaneers', 'ATL' => 'Atlanta Falcons',
            'CAR' => 'Carolina Panthers', 'DAL' => 'Dallas Cowboys', 'NYG' => 'New York Giants',
            'PHI' => 'Philadelphia Eagles', 'WAS' => 'Washington Commanders'
        ];
        
        return $teams[$abbr] ?? $abbr;
    }
}
