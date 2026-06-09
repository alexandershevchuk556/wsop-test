@extends('layouts.fantasy')

@section('title', 'Собрать команду — WSOP Fantasy 2026')

@section('content')
<h1>WSOP Fantasy 2026 — Сбор команды</h1>

<p>Выберите по одному игроку из каждой группы. Суммарная стоимость не должна превышать <strong>180</strong>.
   Назначьте одного игрока капитаном (POY × 1.5).</p>

@if($errors->any())
    <div class="alert alert-error">
        <ul class="error-list">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('fantasy.store') }}" method="POST" id="team-form">
    @csrf

    <div style="margin-bottom: 20px;">
        <label for="user_id"><strong>Пользователь:</strong></label><br>
        <select name="user_id" id="user_id" required style="padding: 6px; min-width: 250px;">
            <option value="">— Выберите пользователя —</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->login }} (ID: {{ $user->id }})
                </option>
            @endforeach
        </select>
        @error('user_id')
            <div class="alert alert-error" style="margin-top: 5px;">{{ $message }}</div>
        @enderror
    </div>

    <table>
        <thead>
            <tr>
                <th>Группа</th>
                <th>Игрок</th>
                <th>Стоимость</th>
            </tr>
        </thead>
        <tbody>
            @for($g = 1; $g <= 7; $g++)
                <tr>
                    <td><strong>{{ $groupNames[$g] }}</strong> (гр. {{ $g }})</td>
                    <td>
                        <select name="players[{{ $g }}]" id="player-group-{{ $g }}" class="player-select" required style="padding: 6px; min-width: 250px;">
                            <option value="">— Выберите игрока —</option>
                            @if(isset($groups[$g]))
                                @foreach($groups[$g] as $player)
                                    <option value="{{ $player->id }}"
                                        data-cost="{{ $player->cost }}"
                                        data-group="{{ $g }}"
                                        {{ old("players.$g") == $player->id ? 'selected' : '' }}>
                                        {{ $player->name }} (стоимость: {{ $player->cost }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </td>
                    <td class="cost-cell" id="cost-{{ $g }}">0</td>
                </tr>
            @endfor
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2"><strong>Итого стоимость:</strong></td>
                <td><strong id="total-cost">0</strong> / 180</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 20px;">
        <label for="captain_id"><strong>Капитан (POY × 1.5):</strong></label><br>
        <select name="captain_id" id="captain_id" required style="padding: 6px; min-width: 250px;">
            <option value="">— Сначала выберите игроков —</option>
        </select>
    </div>

    <div style="margin-top: 20px;">
        <button type="submit" class="btn">Сохранить команду</button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var selects = document.querySelectorAll('.player-select');
    var captainSelect = document.getElementById('captain_id');

    function updateCosts() {
        var total = 0;
        var selectedPlayers = [];

        selects.forEach(function(sel) {
            var group = sel.id.replace('player-group-', '');
            var costCell = document.getElementById('cost-' + group);
            var option = sel.options[sel.selectedIndex];

            if (sel.value && option) {
                var cost = parseInt(option.getAttribute('data-cost')) || 0;
                costCell.textContent = cost;
                total += cost;
                selectedPlayers.push({
                    id: sel.value,
                    name: option.textContent.split(' (стоимость:')[0]
                });
            } else {
                costCell.textContent = '0';
            }
        });

        document.getElementById('total-cost').textContent = total;

        if (total > 180) {
            document.getElementById('total-cost').style.color = 'red';
        } else {
            document.getElementById('total-cost').style.color = 'inherit';
        }

        // Update captain dropdown
        var currentCaptain = captainSelect.value;
        captainSelect.innerHTML = '<option value="">— Выберите капитана —</option>';
        selectedPlayers.forEach(function(p) {
            var opt = document.createElement('option');
            opt.value = p.id;
            opt.textContent = p.name;
            if (p.id == currentCaptain) opt.selected = true;
            captainSelect.appendChild(opt);
        });
    }

    selects.forEach(function(sel) {
        sel.addEventListener('change', updateCosts);
    });

    updateCosts();
});
</script>
@endsection
