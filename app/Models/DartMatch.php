<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class DartMatch extends Model
{
    protected $table = 'matches';
    protected $fillable = ['home_id', 'away_id', 'type', 'legs_to_win', 'home_legs', 'away_legs', 'winner_id'];
    protected $casts = ['home_id' => 'integer', 'away_id' => 'integer', 'legs_to_win' => 'integer'];

    public function legs()
    {
        //shown in Entity relationship diagram in readME.md
        //a given match has mant legs which in turn has many visits
        return $this->hasMany(Leg::class, 'match_id');
    }

    public function hasPlayer(int $id): bool
    {
        return $id === $this->home_id || $id === $this->away_id;
    }
}
