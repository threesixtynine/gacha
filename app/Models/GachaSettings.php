<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;

class GachaSettings extends Model
{

    protected $table = 'mgx_settings';

    protected $primaryKey = 'id';

    protected $fillable = [
        'key', 'value'
    ];
}
