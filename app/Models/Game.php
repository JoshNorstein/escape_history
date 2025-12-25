<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Game extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'room_id',
        'played_at',
        'completed',
        'theme',
        'difficulty',
        'duration_minutes',
        'min_players',
        'max_players',
        'time_left_minutes',
        'hints_used',
        'rating',
        'notes',
    ];

    protected $casts = [
        'played_at' => 'date',
        'completed' => 'boolean',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function players()
    {
        return $this->belongsToMany(Player::class, 'game_player')
            ->withPivot(['role', 'score', 'experience', 'notes'])
            ->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(GameImage::class);
    }
}
