<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'action', 'entity_type', 'entity_id', 'details_json', 'created_at'];

    protected $casts = [
        'details_json' => 'array',
        'created_at' => 'datetime',
    ];
}
