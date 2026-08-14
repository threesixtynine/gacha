<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class GachaItems extends Model
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'item_name', 'item_image_url', 'change', 'status', 'type'
    ];
}
