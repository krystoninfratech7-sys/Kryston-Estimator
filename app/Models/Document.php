<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'project_id', 'doc_type', 'doc_no', 'revision',
        'action', 'html_snapshot', 'created_by', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'revision' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
