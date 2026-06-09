<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlayerSeeder extends Seeder
{
    /**
     * Group names mapping.
     */
    private static $groupNames = [
        1 => 'Волшебники',
        2 => 'Ковбои',
        3 => 'Мечтатели',
        4 => 'Новички',
        5 => 'Пиковая дама',
        6 => 'Старички',
        7 => 'Старый Свет',
    ];

    /**
     * Player data per group: [name, cost].
     * 27 players per group, costs distributed 5-55 to allow valid teams under 180.
     */
    private static $groupPlayers = [
        // Group 1: Волшебники
        1 => [
            ['Josh Reichard', 20], ['Phil Hellmuth', 45], ['Daniel Negreanu', 50],
            ['Doyle Brunson', 40], ['Johnny Chan', 35], ['Phil Ivey', 55],
            ['Erik Seidel', 38], ['Jason Mercier', 22], ['Antonio Esfandiari', 30],
            ['Chris Ferguson', 15], ['Tom Dwan', 28], ['Ben Lamb', 18],
            ['Brandon Adams', 25], ['Justin Bonomo', 42], ['Bryn Kenney', 48],
            ['Stephen Chidwick', 33], ['Alex Foxen', 37], ['David Peters', 31],
            ['Nick Petrangelo', 27], ['Sean Winter', 29], ['Sam Soverel', 24],
            ['Michael Addamo', 44], ['Ali Imsirovic', 36], ['Cary Katz', 20],
            ['Dan Smith', 26], ['Fedor Holz', 39], ['Oleksii Kovalchuk', 12],
        ],
        // Group 2: Ковбои
        2 => [
            ['Josh Arieh', 55], ['Greg Raymer', 22], ['Chris Moneymaker', 30],
            ['Joe Hachem', 28], ['Jerry Yang', 18], ['Peter Eastgate', 25],
            ['Jamie Gold', 15], ['Carlos Mortensen', 20], ['Robert Varkonyi', 12],
            ['Scotty Nguyen', 32], ['Huck Seed', 16], ['Berry Johnston', 10],
            ['Barbara Enright', 8], ['Tom McEvoy', 14], ['Hal Fowler', 9],
            ['Bobby Baldwin', 11], ['Gary Berland', 13], ['Duane Tomlin', 7],
            ['Bill Smith', 6], ['Dick Carson', 5], ['Aubrey Hampton', 8],
            ['Jack Straus', 17], ['Stu Ungar', 50], ['Johnny Moss', 35],
            ['Puggy Pearson', 19], ['Amarillo Slim', 21], ['Brian Sailor', 24],
        ],
        // Group 3: Мечтатели
        3 => [
            ['Frank Brannan', 25], ['Espen Jorstad', 40], ['Adrian Attenborough', 32],
            ['Nick Schulman', 28], ['Jeff Madsen', 22], ['Eric Baldwin', 19],
            ['Jake Schindler', 38], ['Matt Berkey', 30], ['Andrew Brokos', 15],
            ['Nathan Gamble', 18], ['Jonathan Little', 27], ['Ed Miller', 20],
            ['Tommy Angelo', 12], ['Jared Tendler', 16], ['Zachary Elwood', 10],
            ['Doug Polk', 45], ['Ryan Fee', 21], ['Mike McDonald', 34],
            ['Timur Margolin', 29], ['Igor Dubinin', 14], ['Sorel Mizzi', 26],
            ['Dario Minieri', 17], ['Bertrand Grospellier', 42], ['ElkY ElkY', 37],
            ['Fabian Quoss', 23], ['Tobias Reinkemeier', 31], ['Dietrich Fast', 28],
        ],
        // Group 4: Новички
        4 => [
            ['Matt Glantz', 27], ['William Kassouf', 30], ['Mike Matusow', 35],
            ['Shawn Buchanan', 22], ['Kenny Tran', 18], ['John Phan', 15],
            ['David Benyamine', 33], ['Gus Hansen', 40], ['Patrik Antonius', 38],
            ['Viktor Blom', 44], ['Brian Rast', 29], ['Isaac Haxton', 36],
            ['Jason Koon', 41], ['Timofey Kuznetsov', 25], ['Linus Loeliger', 47],
            ['Michael Gagliano', 20], ['Mike Leah', 16], ['Kevin MacPhee', 19],
            ['Rep Porter', 12], ['Mark Radoja', 14], ['Steven Wolansky', 17],
            ['Upeshka De Silva', 11], ['Hans Winzeler', 8], ['Michael Wang', 23],
            ['Ryan Laplante', 26], ['Peter Chien', 13], ['Sandy Tayi', 21],
        ],
        // Group 5: Пиковая дама
        5 => [
            ['Paul Volpe', 5], ['Vanessa Selbst', 35], ['Annette Obrestad', 28],
            ['Maria Ho', 22], ['Liv Boeree', 18], ['Vicky Coren', 15],
            ['Kristen Bicknell', 32], ['Natalie Hofler', 20], ['Loni Harwood', 16],
            ['Kara Scott', 10], ['Gaëlle Garcia', 12], ['Celina Lin', 8],
            ['Tatjana Pasalic', 9], ['Haley Hintze', 7], ['Sofia Lovgren', 14],
            ['Melissa Burr', 11], ['Joanne Liu', 17], ['Cyndy Violette', 13],
            ['JJ Liu', 19], ['Katherine Gorka', 6], ['Nani Dollase', 5],
            ['Oksana Shmurygina', 21], ['Svetlana Gromenkova', 15], ['Olga Iermolcheva', 24],
            ['Lena900', 26], ['Veronika Koster', 30], ['Ana Marquez', 33],
        ],
        // Group 6: Старички
        6 => [
            ['Jared Bleznick', 12], ['Billy Baxter', 8], ['TJ Cloutier', 20],
            ['Men Nguyen', 15], ['David Chiu', 18], ['John Juanda', 25],
            ['Layne Flack', 22], ['Chau Giang', 14], ['Minh Ly', 10],
            ['Hanh Tran', 16], ['Oleg Shemin', 9], ['Mikhail Semin', 11],
            ['Rupert Elder', 13], ['Joe Cada', 30], ['Jonathan Duhamel', 28],
            ['Pius Heinz', 24], ['Greg Merson', 19], ['Ryan Riess', 26],
            ['Martin Jacobson', 33], ['Joe McKeehen', 38], ['Qui Nguyen', 21],
            ['Scott Blumstein', 27], ['John Cynn', 29], ['Hossein Ensan', 35],
            ['Damian Salas', 23], ['Koray Aldemir', 42], ['Julian Martini', 17],
        ],
        // Group 7: Старый Свет
        7 => [
            ['Chris Hunichen', 35], ['Benny Spindler', 22], ['Rainer Kempe', 38],
            ['Steffen Sontheimer', 40], ['Christoph Vogelsang', 30], ['Felix Schneiders', 18],
            ['Jan Schwippert', 15], ['Malte Moennig', 12], ['Sascha Lengert', 10],
            ['Paul Michaelis', 14], ['Marius Gierse', 8], ['Lukas Robinson', 20],
            ['Oleksandr Shpak', 16], ['Ivan Banov', 19], ['Andriy Lyubovetskiy', 24],
            ['Sergii Krasnolutskyy', 21], ['Dmitry Yarchuk', 13], ['Pavel Plesuv', 33],
            ['Artur Martirosian', 45], ['Aleksandr Zhigalov', 28], ['Nikolay Ponomarev', 17],
            ['Kirill Goryachev', 25], ['Vladimir Schemelev', 11], ['Sergey Lebedev', 9],
            ['Maxim Lykov', 27], ['Ivan Shevchenko', 23], ['Artem Litvinov', 31],
        ],
    ];

    public function run()
    {
        // Seed players
        foreach (self::$groupPlayers as $groupNum => $players) {
            foreach ($players as [$name, $cost]) {
                Player::create([
                    'name' => $name,
                    'group_number' => $groupNum,
                    'cost' => $cost,
                    'poy_score' => rand(0, 300),
                    'poy_updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Seeded 189 players (7 groups × 27 players)');

        // Seed some test users for testing
        $testUsers = [
            ['login' => 'admin', 'insert_datetime' => '2025-01-15 10:00:00'],
            ['login' => 'player1', 'insert_datetime' => '2025-06-01 12:00:00'],
            ['login' => 'player2', 'insert_datetime' => '2026-01-20 08:30:00'],
            ['login' => 'player3', 'insert_datetime' => '2026-05-30 23:59:00'],
            ['login' => 'late_user', 'insert_datetime' => '2026-06-05 10:00:00'], // ineligible
        ];

        foreach ($testUsers as $userData) {
            User::firstOrCreate(
                ['login' => $userData['login']],
                $userData
            );
        }

        $this->command->info('Seeded 5 test users (4 eligible, 1 ineligible)');
    }
}
