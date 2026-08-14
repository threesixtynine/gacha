<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class UserRedeem extends Model
{
    protected $fillable = [
        'id', 'voucher_code', 'user_id', 'gender', 'nickname', 'redeem_date', 'redeem_date',
    ];
}
