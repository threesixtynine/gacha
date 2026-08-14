<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class GachaVoucherTransactions extends Model
{
    protected $primaryKey = 'id';


    protected $table = 'mgx_gacha_voucher_transactions';

    protected $fillable = [
        'user_sn', 'voucher_code','item_name','event_id'
    ];
}
