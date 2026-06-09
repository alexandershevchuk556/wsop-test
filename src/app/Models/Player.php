<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'group_number',
        'cost',
        'poy_score',
        'poy_updated_at',
    ];

    protected $casts = [
        'group_number' => 'integer',
        'cost' => 'integer',
        'poy_score' => 'integer',
        'poy_updated_at' => 'datetime',
    ];

    /**
     * Teams that have this player.
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_player');
    }
}
