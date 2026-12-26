<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'estimate_no', 'revision', 'status', 'client_name', 'client_mobile',
        'client_address', 'site', 'project_type', 'package', 'levels',
        'mode', 'basis', 'floor_area', 'future_plan', 'requirement',
        'floors_json', 'extras_json', 'totals_json', 'created_by',
        'approved_by', 'approved_at',
    ];

    protected $casts = [
        'floors_json' => 'array',
        'extras_json' => 'array',
        'totals_json' => 'array',
        'approved_at' => 'datetime',
        'floor_area' => 'float',
        'levels' => 'integer',
        'revision' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
