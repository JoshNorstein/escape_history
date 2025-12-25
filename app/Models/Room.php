<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'city_id',
        'name',
        'description',
        'notes',
    ];

    public function games()
    {
        return $this->hasMany(Game::class);
    }
}
