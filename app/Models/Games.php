<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class Games extends Model
{
    protected $fillable = [
        'game_id', 'game_name', 'status',
    ];
}
