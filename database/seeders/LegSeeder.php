<?php

namespace Database\Seeders;

use App\Models\DartMatch;
use Illuminate\Database\Seeder;

class LegSeeder extends Seeder
{
    public function run(): void
    {
        foreach (DartMatch::whereNotNull('winner_id')->doesntHave('legs')->get() as $match) {
            $homeWon = (int) $match->winner_id === $match->home_id;
            $loser = $homeWon ? $match->away_id : $match->home_id;
            $loserLegs = $homeWon ? $match->away_legs : $match->home_legs;
            $winners = collect()
                ->concat(array_fill(0, $match->legs_to_win - 1, $match->winner_id))
                ->concat($loserLegs > 0 ? array_fill(0, $loserLegs, $loser) : [])
                ->shuffle()
                ->push($match->winner_id);

            foreach ($winners as $index => $winnerId) {
                $match->legs()->create(['leg_number' => $index + 1, 'winner_id' => $winnerId]);
            }
        }
    }
}
