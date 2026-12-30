<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InteriorEstimate extends Model
{
    protected $fillable = [
        'estimate_no', 'client_name', 'client_mobile', 'site',
        'project_type', 'items_json', 'summary_json', 'created_by',
    ];

    protected $casts = [
        'items_json' => 'array',
        'summary_json' => 'array',
    ];
}
