<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            // Primary key from Sleeper API
            $table->string('player_id')->primary();
            
            // External service IDs
            $table->string('espn_id')->nullable()->index();
            $table->string('yahoo_id')->nullable()->index();
            $table->string('rotowire_id')->nullable()->index();
            $table->string('fantasy_data_id')->nullable()->index();
            $table->string('sportradar_id')->nullable()->index();
            $table->string('gsis_id')->nullable()->index();
            $table->string('swish_id')->nullable()->index();
            $table->string('opta_id')->nullable()->index();
            $table->string('pandascore_id')->nullable()->index();
            $table->string('oddsjam_id')->nullable()->index();
            $table->string('rotoworld_id')->nullable()->index();
            $table->string('stats_id')->nullable()->index();
            
            // Player names and search
            $table->string('full_name')->nullable()->index();
            $table->string('first_name')->nullable()->index();
            $table->string('last_name')->nullable()->index();
            $table->string('search_full_name')->nullable()->index();
            $table->string('search_first_name')->nullable()->index();
            $table->string('search_last_name')->nullable()->index();
            $table->integer('search_rank')->nullable()->index();
            
            // Position and fantasy info
            $table->string('position')->nullable()->index();
            $table->json('fantasy_positions')->nullable();
            $table->string('team_abbr')->nullable()->index();
            $table->string('team')->nullable();
            $table->string('number')->nullable();
            
            // Physical attributes
            $table->string('height')->nullable();
            $table->integer('weight')->nullable();
            $table->integer('age')->nullable();
            $table->integer('years_exp')->nullable();
            
            // Background information
            $table->string('college')->nullable()->index();
            $table->string('high_school')->nullable();
            $table->string('birth_city')->nullable();
            $table->string('birth_state')->nullable();
            $table->string('birth_country')->nullable();
            $table->string('birth_date')->nullable();
            
            // Status and availability
            $table->boolean('active')->default(true)->index();
            $table->string('status')->nullable()->index();
            $table->string('injury_status')->nullable()->index();
            $table->string('injury_body_part')->nullable();
            $table->string('injury_start_date')->nullable();
            $table->text('injury_notes')->nullable();
            
            // Practice and participation
            $table->string('practice_description')->nullable();
            $table->string('practice_participation')->nullable();
            $table->string('news_updated')->nullable();
            
            // Additional information
            $table->string('competitions')->nullable();
            $table->string('hashtag')->nullable();
            $table->string('depth_chart_position')->nullable();
            $table->integer('depth_chart_order')->nullable();
            $table->string('team_changed_at')->nullable();
            $table->string('sport')->default('nfl');
            $table->json('metadata')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes for common queries
            $table->index(['position', 'active']);
            $table->index(['team_abbr', 'active']);
            $table->index(['active', 'status']);
            $table->index(['full_name', 'active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
