<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class VGachaItemVouchers extends Model
{

    protected $table = 'v_gacha_item_vouchers';

    protected $fillable = [
        'item_name','item_id', 'item_image_url','voucher_code'
    ];
}
