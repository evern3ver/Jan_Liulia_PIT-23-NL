<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;

class Conference extends Model
{
    protected $fillable = [
        'title',
        'description',
        'lecturers',
        'date',
        'time',
        'address',
        'max_participants',
    ];


    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_conferences')->withTimestamps();
    }

    //is in the past
    public function getIsPastAttribute(): bool
    {
        return Carbon::parse($this->date)->isPast();
    }

    // count registerd participants
    public function getRegisteredAttribute(): int
    {
        return $this->users()->count();
    }
}
