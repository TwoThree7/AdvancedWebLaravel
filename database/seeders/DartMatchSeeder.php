<?php

namespace Database\Seeders;

use App\Models\DartMatch;
use App\Models\Player;
use Illuminate\Database\Seeder;

class DartMatchSeeder extends Seeder
{
    public function run(): void
    {
        $players = Player::pluck('id');

        if ($players->count() < 2) {
            $this->command->warn('At least 2 players are needed to seed matches.');
            return;
        }

        for ($i = 0; $i < 12; $i++) {
            [$home, $away] = $players->shuffle()->take(2)->values()->all();
            $toWin = rand(2, 3);
            $loserLegs = rand(0, $toWin - 1);
            $homeWins = (bool) rand(0, 1);
            $date = now()->subDays(12 - $i);

            DartMatch::forceCreate([
                'home_id' => $home,
                'away_id' => $away,
                'type' => rand(0, 3) === 0 ? 301 : 501,
                'legs_to_win' => $toWin,
                'home_legs' => $homeWins ? $toWin : $loserLegs,
                'away_legs' => $homeWins ? $loserLegs : $toWin,
                'winner_id' => $homeWins ? $home : $away,
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
    }
}
