<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name',
        'created_by'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    public function users()
    {
        return $this->belongsToMany(User::class);
    }

   
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}