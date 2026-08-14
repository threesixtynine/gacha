<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class GachaEvents extends Model
{

    protected $table = 'mgx_gacha_events';

    protected $primaryKey = 'id';

    protected $fillable = [
        'event_name', 'status', 'start_period', 'end_period', 'event_image'
    ];
}
