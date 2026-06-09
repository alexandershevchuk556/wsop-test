@extends('layouts.fantasy')

@section('title', 'Лидерборд — WSOP Fantasy 2026')

@section('content')
<h1>WSOP Fantasy 2026 — Народный драфт</h1>

@if($teams->isEmpty())
    <p>Пока нет ни одной команды. <a href="{{ route('fantasy.create') }}">Соберите первую!</a></p>
@else
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Пользователь</th>
                <th>Игроки</th>
                <th>Стоимость</th>
                <th>POY (итого)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teams as $index => $entry)
                @php
                    $team = $entry['team'];
                    $totalPoy = $entry['total_poy'];
                    $totalCost = $entry['total_cost'];
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $team->user->login }}</strong></td>
                    <td>
                        <table style="width: 100%; border: none; background: transparent;">
                            <tr style="background: transparent;">
                                <th style="background: #555; padding: 4px 8px; font-size: 12px;">Игрок</th>
                                <th style="background: #555; padding: 4px 8px; font-size: 12px;">Группа</th>
                                <th style="background: #555; padding: 4px 8px; font-size: 12px;">Стоимость</th>
                                <th style="background: #555; padding: 4px 8px; font-size: 12px;">POY</th>
                                <th style="background: #555; padding: 4px 8px; font-size: 12px;"></th>
                            </tr>
                            @foreach($team->players->sortBy('group_number') as $player)
                                <tr style="background: transparent;">
                                    <td style="padding: 4px 8px; border-bottom: 1px solid #eee; font-size: 12px;">
                                        {{ $player->name }}
                                    </td>
                                    <td style="padding: 4px 8px; border-bottom: 1px solid #eee; font-size: 12px;">
                                        {{ $player->group_number }}
                                    </td>
                                    <td style="padding: 4px 8px; border-bottom: 1px solid #eee; font-size: 12px;">
                                        {{ $player->cost }}
                                    </td>
                                    <td style="padding: 4px 8px; border-bottom: 1px solid #eee; font-size: 12px;">
                                        @if($team->captain_player_id === $player->id)
                                            {{ $player->poy_score }} × 1.5 = <strong>{{ (int) floor($player->poy_score * 1.5) }}</strong>
                                        @else
                                            {{ $player->poy_score }}
                                        @endif
                                    </td>
                                    <td style="padding: 4px 8px; border-bottom: 1px solid #eee; font-size: 12px;">
                                        @if($team->captain_player_id === $player->id)
                                            <span class="captain">★ Капитан</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                    <td><strong>{{ $totalCost }}</strong></td>
                    <td><strong style="font-size: 16px;">{{ $totalPoy }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
