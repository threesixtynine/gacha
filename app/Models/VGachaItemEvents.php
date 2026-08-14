<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class VGachaItemEvents extends Model
{

    protected $table = 'v_gacha_events_items';


    protected $primaryKey = 'id';

    protected $fillable = [
        'event_name', 'start_period', 'end_period', 'event_status', 'event_image','item_name','item_id','change','type'
    ];
}
