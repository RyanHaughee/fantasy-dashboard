import { describe, it, expect } from 'vitest';
import type { Player, PlayerSearch, PlayerFilter, PlayerSort } from '../Player';

describe('Player Interface', () => {
  it('should allow valid player data', () => {
    const player: Player = {
      player_id: '12345',
      full_name: 'Test Player',
      position: 'QB',
      team_abbr: 'NE',
      active: true,
      age: 25,
      years_exp: 3,
      college: 'Test University',
      weight: 220,
      height: '6\'2"',
      fantasy_positions: ['QB'],
      status: 'Active',
      sport: 'nfl',
    };

    expect(player.player_id).toBe('12345');
    expect(player.full_name).toBe('Test Player');
    expect(player.position).toBe('QB');
    expect(player.active).toBe(true);
  });

  it('should allow optional fields to be undefined', () => {
    const player: Player = {
      player_id: '67890',
      full_name: 'Test Player 2',
      active: false,
    };

    expect(player.player_id).toBe('67890');
    expect(player.full_name).toBe('Test Player 2');
    expect(player.active).toBe(false);
    expect(player.position).toBeUndefined();
    expect(player.team_abbr).toBeUndefined();
  });

  it('should allow null values for optional fields', () => {
    const player: Player = {
      player_id: '11111',
      full_name: 'Test Player 3',
      active: true,
      position: null,
      team_abbr: null,
      age: null,
      years_exp: null,
    };

    expect(player.player_id).toBe('11111');
    expect(player.position).toBeNull();
    expect(player.team_abbr).toBeNull();
  });

  it('should work with PlayerSearch interface', () => {
    const search: PlayerSearch = {
      query: 'Mahomes',
      position: 'QB',
      team: 'KC',
      active: true,
      limit: 10,
    };

    expect(search.query).toBe('Mahomes');
    expect(search.position).toBe('QB');
    expect(search.limit).toBe(10);
  });

  it('should work with PlayerFilter interface', () => {
    const filter: PlayerFilter = {
      position: ['QB', 'RB'],
      team: ['KC', 'NE'],
      active: true,
      age_min: 20,
      age_max: 30,
      years_exp_min: 0,
      years_exp_max: 5,
    };

    expect(filter.position).toEqual(['QB', 'RB']);
    expect(filter.active).toBe(true);
    expect(filter.age_min).toBe(20);
  });

  it('should work with PlayerSort interface', () => {
    const sort: PlayerSort = {
      field: 'full_name',
      direction: 'asc',
    };

    expect(sort.field).toBe('full_name');
    expect(sort.direction).toBe('asc');
  });

  it('should allow array fields to be properly typed', () => {
    const player: Player = {
      player_id: '22222',
      full_name: 'Test Player 4',
      active: true,
      fantasy_positions: ['QB', 'RB'],
      metadata: { key: 'value', number: 42 },
    };

    expect(player.fantasy_positions).toEqual(['QB', 'RB']);
    expect(player.metadata).toEqual({ key: 'value', number: 42 });
  });

  it('should enforce required fields', () => {
    // This should cause a TypeScript error if player_id is missing
    // @ts-expect-error - player_id is required
    const invalidPlayer: Player = {
      full_name: 'Invalid Player',
      active: true,
    };

    // This should cause a TypeScript error if active is missing
    // @ts-expect-error - active is required
    const invalidPlayer2: Player = {
      player_id: '33333',
      full_name: 'Invalid Player 2',
    };
  });
}); 