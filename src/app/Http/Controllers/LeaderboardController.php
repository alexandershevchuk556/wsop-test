<?php

namespace App\Http\Controllers;

use App\Models\Team;

class LeaderboardController extends Controller
{
    /**
     * Display the leaderboard (all teams sorted by total POY descending).
     */
    public function index()
    {
        $teams = Team::with(['user', 'players', 'captain'])
            ->get()
            ->map(function (Team $team) {
                return [
                    'team' => $team,
                    'total_poy' => $team->total_poy,
                    'total_cost' => $team->total_cost,
                ];
            })
            ->sortByDesc('total_poy')
            ->values();

        return view('fantasy.leaderboard', compact('teams'));
    }
}
