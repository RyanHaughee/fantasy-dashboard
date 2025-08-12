/**
 * Player Interface
 * 
 * TypeScript interface representing a player from the Sleeper API.
 * This interface matches the Laravel Player model exactly.
 */

export interface Player {
  // Primary identifier from Sleeper API
  player_id: string;
  
  // External service IDs
  espn_id?: string | null;
  yahoo_id?: string | null;
  rotowire_id?: string | null;
  fantasy_data_id?: string | null;
  sportradar_id?: string | null;
  gsis_id?: string | null;
  swish_id?: string | null;
  opta_id?: string | null;
  pandascore_id?: string | null;
  oddsjam_id?: string | null;
  rotoworld_id?: string | null;
  stats_id?: string | null;
  
  // Player names and search
  full_name?: string | null;
  first_name?: string | null;
  last_name?: string | null;
  search_full_name?: string | null;
  search_first_name?: string | null;
  search_last_name?: string | null;
  search_rank?: number | null;
  
  // Position and fantasy info
  position?: string | null;
  fantasy_positions?: string[] | null;
  team_abbr?: string | null;
  team?: string | null;
  number?: string | null;
  
  // Physical attributes
  height?: string | null;
  weight?: number | null;
  age?: number | null;
  years_exp?: number | null;
  
  // Background information
  college?: string | null;
  high_school?: string | null;
  birth_city?: string | null;
  birth_state?: string | null;
  birth_country?: string | null;
  birth_date?: string | null;
  
  // Status and availability
  active: boolean;
  status?: string | null;
  injury_status?: string | null;
  injury_body_part?: string | null;
  injury_start_date?: string | null;
  injury_notes?: string | null;
  
  // Practice and participation
  practice_description?: string | null;
  practice_participation?: string | null;
  news_updated?: string | null;
  
  // Additional information
  competitions?: string | null;
  hashtag?: string | null;
  depth_chart_position?: string | null;
  depth_chart_order?: number | null;
  team_changed_at?: string | null;
  sport?: string | null;
  metadata?: Record<string, any> | null;
  
  // Timestamps
  created_at?: string | null;
  updated_at?: string | null;
}

/**
 * Player Search Interface
 * 
 * Interface for player search functionality
 */
export interface PlayerSearch {
  query: string;
  position?: string;
  team?: string;
  active?: boolean;
  limit?: number;
}

/**
 * Player Filter Interface
 * 
 * Interface for filtering players
 */
export interface PlayerFilter {
  position?: string[];
  team?: string[];
  active?: boolean;
  injury_status?: string[];
  age_min?: number;
  age_max?: number;
  years_exp_min?: number;
  years_exp_max?: number;
  college?: string[];
}

/**
 * Player Sort Interface
 * 
 * Interface for sorting players
 */
export interface PlayerSort {
  field: keyof Player;
  direction: 'asc' | 'desc';
}

/**
 * Player List Response Interface
 * 
 * Interface for paginated player list responses
 */
export interface PlayerListResponse {
  data: Player[];
  pagination: {
    current_page: number;
    per_page: number;
    total: number;
    last_page: number;
  };
  filters?: PlayerFilter;
  sort?: PlayerSort;
}

/**
 * Player Stats Interface
 * 
 * Interface for player statistics (to be expanded)
 */
export interface PlayerStats {
  player_id: string;
  season: number;
  week?: number;
  // Additional stats fields will be added as needed
}

/**
 * Player News Interface
 * 
 * Interface for player news and updates
 */
export interface PlayerNews {
  player_id: string;
  title: string;
  content: string;
  source: string;
  published_at: string;
  url?: string;
}

/**
 * Player Injury Interface
 * 
 * Interface for player injury information
 */
export interface PlayerInjury {
  player_id: string;
  status: string;
  body_part?: string;
  start_date?: string;
  notes?: string;
  expected_return?: string;
}

/**
 * Player Depth Chart Interface
 * 
 * Interface for player depth chart position
 */
export interface PlayerDepthChart {
  player_id: string;
  position: string;
  order: number;
  team: string;
  updated_at: string;
}

/**
 * Utility type for creating a new player
 */
export type CreatePlayerData = Omit<Player, 'player_id' | 'created_at' | 'updated_at'>;

/**
 * Utility type for updating a player
 */
export type UpdatePlayerData = Partial<Omit<Player, 'player_id' | 'created_at' | 'updated_at'>>;

/**
 * Player API Response Interface
 * 
 * Interface for API responses containing player data
 */
export interface PlayerApiResponse {
  success: boolean;
  data?: Player | Player[];
  message?: string;
  errors?: Record<string, string[]>;
} 