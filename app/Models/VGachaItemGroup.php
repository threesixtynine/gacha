<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class VGachaItemGroup extends Model
{

    protected $table = 'v_gacha_item_groups';

    protected $fillable = [
        'group_id','item_group_name', 'group_change'
    ];
}
