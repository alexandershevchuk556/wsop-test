<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'user_id',
        'captain_player_id',
    ];

    /**
     * The user who owns this team.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Players in this team (many-to-many).
     */
    public function players()
    {
        return $this->belongsToMany(Player::class, 'team_player');
    }

    /**
     * The captain player.
     */
    public function captain()
    {
        return $this->belongsTo(Player::class, 'captain_player_id');
    }

    /**
     * Calculate total POY score for the team (with captain 1.5x multiplier).
     */
    public function getTotalPoyAttribute(): float
    {
        $total = 0;

        foreach ($this->players as $player) {
            $score = $player->poy_score;
            if ($player->id === $this->captain_player_id) {
                $score = (int) floor($score * 1.5);
            }
            $total += $score;
        }

        return $total;
    }

    /**
     * Calculate total cost of all players.
     */
    public function getTotalCostAttribute(): int
    {
        return $this->players->sum('cost');
    }
}
