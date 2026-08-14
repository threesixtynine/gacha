<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class GachaItemVouchers extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'item_id', 'event_id', 'voucher_code'
    ];
}
