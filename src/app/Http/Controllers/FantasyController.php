<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FantasyController extends Controller
{
    /**
     * Show the team selection form.
     */
    public function create()
    {
        $groups = Player::all()->groupBy('group_number');

        // Only eligible users (registered before June 3, 2026)
        $users = User::whereNotNull('insert_datetime')
            ->where('insert_datetime', '<', '2026-06-03 00:00:00')
            ->orderBy('login')
            ->get();

        // Exclude users who already have a team
        $existingUserIds = Team::pluck('user_id')->toArray();
        $users = $users->filter(function ($user) use ($existingUserIds) {
            return !in_array($user->id, $existingUserIds);
        })->values();

        $groupNames = [
            1 => 'Волшебники',
            2 => 'Ковбои',
            3 => 'Мечтатели',
            4 => 'Новички',
            5 => 'Пиковая дама',
            6 => 'Старички',
            7 => 'Старый Свет',
        ];

        return view('fantasy.create', compact('groups', 'users', 'groupNames'));
    }

    /**
     * Store a new team.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:user,id',
            'players' => 'required|array|size:7',
            'players.*' => 'required|integer|exists:players,id',
            'captain_id' => 'required|integer|exists:players,id',
        ], [
            'user_id.required' => 'Выберите пользователя',
            'user_id.exists' => 'Пользователь не найден',
            'players.required' => 'Выберите игроков',
            'players.size' => 'Необходимо выбрать ровно 7 игроков (по одному из каждой группы)',
            'captain_id.required' => 'Выберите капитана',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $userId = (int) $request->input('user_id');
        $playerIds = array_map('intval', $request->input('players'));
        $captainId = (int) $request->input('captain_id');

        // Check user eligibility
        $user = User::findOrFail($userId);
        if (!$user->isEligible()) {
            return redirect()->back()
                ->withErrors(['user_id' => 'Пользователь не соответствует требованиям (зарегистрирован после 3 июня 2026)'])
                ->withInput();
        }

        // Check user doesn't already have a team
        if (Team::where('user_id', $userId)->exists()) {
            return redirect()->back()
                ->withErrors(['user_id' => 'У этого пользователя уже есть команда'])
                ->withInput();
        }

        // Check captain is among selected players
        if (!in_array($captainId, $playerIds)) {
            return redirect()->back()
                ->withErrors(['captain_id' => 'Капитан должен быть одним из выбранных игроков'])
                ->withInput();
        }

        // Validate players: one from each group, no duplicates
        $players = Player::whereIn('id', $playerIds)->get();

        if ($players->count() !== 7) {
            return redirect()->back()
                ->withErrors(['players' => 'Не все игроки найдены'])
                ->withInput();
        }

        // Check unique players (no duplicates)
        if ($players->pluck('id')->unique()->count() !== 7) {
            return redirect()->back()
                ->withErrors(['players' => 'Нельзя выбрать одного и того же игрока дважды'])
                ->withInput();
        }

        // Check one player from each group (groups 1-7)
        $selectedGroups = $players->pluck('group_number')->sort()->values()->toArray();
        if ($selectedGroups !== [1, 2, 3, 4, 5, 6, 7]) {
            return redirect()->back()
                ->withErrors(['players' => 'Необходимо выбрать ровно по одному игроку из каждой группы'])
                ->withInput();
        }

        // Check total cost <= 180
        $totalCost = $players->sum('cost');
        if ($totalCost > 180) {
            return redirect()->back()
                ->withErrors(['players' => "Суммарная стоимость игроков ({$totalCost}) превышает лимит 180"])
                ->withInput();
        }

        // Save team in transaction
        DB::transaction(function () use ($userId, $playerIds, $captainId) {
            $team = Team::create([
                'user_id' => $userId,
                'captain_player_id' => $captainId,
            ]);

            $team->players()->attach($playerIds);
        });

        return redirect()->route('leaderboard')
            ->with('success', 'Команда успешно создана!');
    }
}
