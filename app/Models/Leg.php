<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leg extends Model
{
    protected $fillable = ['match_id', 'leg_number', 'winner_id'];

    public function match()
    {
        return $this->belongsTo(DartMatch::class, 'match_id');
    }

    public function visits()
    {
        //Shown in entity relationship diagram 
        //A given leg has many visits
        return $this->hasMany(Visit::class);
    }
//standard 3 dart visit 
    public function addVisit(int $playerId, int $score, int $dartsThrown = 3, int $dartsAtDouble = 0, bool $isBust = false): Visit
    {
        return $this->visits()->create([
            'player_id' => $playerId,
            'score' => $score,
            'darts_thrown' => $dartsThrown,
            'darts_at_double' => $dartsAtDouble,
            'is_bust' => $isBust,
        ]);
    }

    //assign winning player id to the leg
    public function setWinner(int $winnerId): void
    {
        $this->update(['winner_id' => $winnerId]);
    }
}
