<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterSetting extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'setting_key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['setting_key', 'value_json', 'updated_by', 'updated_at'];

    protected $casts = [
        'value_json' => 'array',
        'updated_at' => 'datetime',
    ];
}
