<?php

namespace Database\Seeders;

use App\Models\Leg;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Leg::with('match')->whereNotNull('winner_id')->doesntHave('visits')->get() as $leg) {
            $match = $leg->match;
            $players = [$match->home_id, $match->away_id];
            $remaining = [(int) $match->type, (int) $match->type];
            $turn = ($leg->leg_number - 1) % 2; // the starter alternates each leg

            while (true) {
                $isWinner = $players[$turn] === (int) $leg->winner_id;
                $left = $remaining[$turn];

                if ($isWinner && $left <= 100) {
                    $leg->addVisit($players[$turn], $left, 3, 1);
                    break;
                }

                $score = rand($isWinner ? 45 : 26, 99);
                if ($left > 200 && rand(1, 8) === 1) {
                    $score = [100, 140, 180][rand(0, 2)];
                }
                $bust = $left - $score < 2;

                $leg->addVisit($players[$turn], $score, 3, 0, $bust);

                if (!$bust) {
                    $remaining[$turn] -= $score;
                }
                $turn = 1 - $turn;
            }
        }
    }
}
