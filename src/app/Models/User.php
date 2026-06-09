<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user';

    public $timestamps = false;

    protected $fillable = [
        'login',
        'insert_datetime',
    ];

    protected $casts = [
        'insert_datetime' => 'datetime',
    ];

    /**
     * User's fantasy team (one-to-one).
     */
    public function team()
    {
        return $this->hasOne(Team::class, 'user_id');
    }

    /**
     * Whether user is eligible to participate (registered before June 3, 2026).
     */
    public function isEligible(): bool
    {
        if (!$this->insert_datetime) {
            return false;
        }

        return $this->insert_datetime->lt(
            \Carbon\Carbon::parse('2026-06-03 00:00:00')
        );
    }
}
