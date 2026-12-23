<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = ['leg_id', 'player_id', 'score', 'darts_thrown', 'darts_at_double', 'is_bust'];
    protected $casts = ['is_bust' => 'boolean'];

    public function leg()
    {
        return $this->belongsTo(Leg::class);
    }
}
