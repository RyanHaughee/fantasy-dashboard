<?php

namespace Database\Seeders;

use App\Models\Player;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Seeding players...');
        
        // Create a variety of players for development
        $this->createQuarterbacks();
        $this->createRunningBacks();
        $this->createWideReceivers();
        $this->createTightEnds();
        $this->createKickers();
        $this->createDefenses();
        
        $this->command->info('Player seeding completed!');
    }

    /**
     * Create quarterback players.
     */
    private function createQuarterbacks(): void
    {
        $this->command->info('Creating quarterbacks...');
        
        // Create some realistic QBs
        Player::factory()->count(20)->quarterback()->create();
        
        // Create some specific well-known QBs
        Player::factory()->create([
            'player_id' => 'QB001',
            'full_name' => 'Patrick Mahomes',
            'first_name' => 'Patrick',
            'last_name' => 'Mahomes',
            'position' => 'QB',
            'fantasy_positions' => ['QB'],
            'team_abbr' => 'KC',
            'team' => 'Kansas City Chiefs',
            'number' => '15',
            'age' => 28,
            'years_exp' => 7,
            'college' => 'Texas Tech',
            'active' => true,
            'status' => 'Active',
            'metadata' => ['pro_bowl', 'all_pro'],
        ]);
        
        Player::factory()->create([
            'player_id' => 'QB002',
            'full_name' => 'Josh Allen',
            'first_name' => 'Josh',
            'last_name' => 'Allen',
            'position' => 'QB',
            'fantasy_positions' => ['QB'],
            'team_abbr' => 'BUF',
            'team' => 'Buffalo Bills',
            'number' => '17',
            'age' => 28,
            'years_exp' => 6,
            'college' => 'Wyoming',
            'active' => true,
            'status' => 'Active',
            'metadata' => ['pro_bowl'],
        ]);
    }

    /**
     * Create running back players.
     */
    private function createRunningBacks(): void
    {
        $this->command->info('Creating running backs...');
        
        Player::factory()->count(30)->runningBack()->create();
        
        // Create some specific well-known RBs
        Player::factory()->create([
            'player_id' => 'RB001',
            'full_name' => 'Christian McCaffrey',
            'first_name' => 'Christian',
            'last_name' => 'McCaffrey',
            'position' => 'RB',
            'fantasy_positions' => ['RB'],
            'team_abbr' => 'SF',
            'team' => 'San Francisco 49ers',
            'number' => '23',
            'age' => 28,
            'years_exp' => 7,
            'college' => 'Stanford',
            'active' => true,
            'status' => 'Active',
            'metadata' => ['pro_bowl', 'all_pro'],
        ]);
    }

    /**
     * Create wide receiver players.
     */
    private function createWideReceivers(): void
    {
        $this->command->info('Creating wide receivers...');
        
        Player::factory()->count(40)->wideReceiver()->create();
        
        // Create some specific well-known WRs
        Player::factory()->create([
            'player_id' => 'WR001',
            'full_name' => 'Tyreek Hill',
            'first_name' => 'Tyreek',
            'last_name' => 'Hill',
            'position' => 'WR',
            'fantasy_positions' => ['WR'],
            'team_abbr' => 'MIA',
            'team' => 'Miami Dolphins',
            'number' => '10',
            'age' => 30,
            'years_exp' => 8,
            'college' => 'West Alabama',
            'active' => true,
            'status' => 'Active',
            'metadata' => ['pro_bowl', 'all_pro'],
        ]);
    }

    /**
     * Create tight end players.
     */
    private function createTightEnds(): void
    {
        $this->command->info('Creating tight ends...');
        
        Player::factory()->count(25)->tightEnd()->create();
        
        // Create some specific well-known TEs
        Player::factory()->create([
            'player_id' => 'TE001',
            'full_name' => 'Travis Kelce',
            'first_name' => 'Travis',
            'last_name' => 'Kelce',
            'position' => 'TE',
            'fantasy_positions' => ['TE'],
            'team_abbr' => 'KC',
            'team' => 'Kansas City Chiefs',
            'number' => '87',
            'age' => 34,
            'years_exp' => 11,
            'college' => 'Cincinnati',
            'active' => true,
            'status' => 'Active',
            'metadata' => ['pro_bowl', 'all_pro'],
        ]);
    }

    /**
     * Create kicker players.
     */
    private function createKickers(): void
    {
        $this->command->info('Creating kickers...');
        
        Player::factory()->count(15)->create([
            'position' => 'K',
            'fantasy_positions' => ['K'],
            'weight' => \Faker\Factory::create()->numberBetween(160, 200),
            'height' => \Faker\Factory::create()->randomElement(['5\'9"', '5\'10"', '5\'11"', '6\'0"', '6\'1"', '6\'2"']),
        ]);
    }

    /**
     * Create defense players.
     */
    private function createDefenses(): void
    {
        $this->command->info('Creating defenses...');
        
        Player::factory()->count(32)->create([
            'position' => 'DEF',
            'fantasy_positions' => ['DEF'],
            'full_name' => function() {
                $teams = ['NE', 'KC', 'BUF', 'MIA', 'NYJ', 'CIN', 'BAL', 'PIT', 'CLE', 'HOU', 'IND', 'JAX', 'TEN', 'DEN', 'LV', 'LAC', 'LAR', 'ARI', 'SF', 'SEA', 'GB', 'MIN', 'CHI', 'DET', 'NO', 'TB', 'ATL', 'CAR', 'DAL', 'NYG', 'PHI', 'WAS'];
                $team = \Faker\Factory::create()->randomElement($teams);
                return $team . ' Defense';
            },
            'team_abbr' => function() {
                $teams = ['NE', 'KC', 'BUF', 'MIA', 'NYJ', 'CIN', 'BAL', 'PIT', 'CLE', 'HOU', 'IND', 'JAX', 'TEN', 'DEN', 'LV', 'LAC', 'LAR', 'ARI', 'SF', 'SEA', 'GB', 'MIN', 'CHI', 'DET', 'NO', 'TB', 'ATL', 'CAR', 'DAL', 'NYG', 'PHI', 'WAS'];
                return \Faker\Factory::create()->randomElement($teams);
            },
            'weight' => null,
            'height' => null,
            'age' => null,
            'years_exp' => null,
            'college' => null,
            'high_school' => null,
            'birth_city' => null,
            'birth_state' => null,
            'birth_country' => null,
            'birth_date' => null,
        ]);
    }
}
