<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GameImage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'game_id',
        'src',
        'thumb',
        'description',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}