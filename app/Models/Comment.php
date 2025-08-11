<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'commented_by',
        'project_id',
        'comment',
    ];
    
    public function commentBy()
    {
        return $this->belongsTo(User::class, 'commented_by');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
