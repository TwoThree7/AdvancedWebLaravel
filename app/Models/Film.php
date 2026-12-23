<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    public function getAge(): int
    {
        return Date('Y') - $this->year;
    }
    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }
}
