<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Player extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'nickname',
        'email',
        'notes',
    ];

    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_player')
            ->withPivot(['role', 'score', 'experience', 'notes'])
            ->withTimestamps();
    }
}
