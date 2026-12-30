<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InteriorRate extends Model
{
    protected $table = 'interior_rate_master';

    protected $fillable = ['category', 'item_name', 'unit', 'material_rate', 'labour_rate'];

    protected $casts = [
        'material_rate' => 'float',
        'labour_rate' => 'float',
    ];
}
