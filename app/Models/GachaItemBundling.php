<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class GachaItemBundling extends Model
{
    protected $fillable = [
        'id', 'event_id', 'voucher_code', 'status', 'notes',
    ];
}
