<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teachers extends Model
{
    protected $fillable = [
        'name',
        'email',
    
    ];

    public function subjects()
    {
        return $this->hasOne(subjects::class);
    }

    public function classrooms()
    {
        return $this->hasMany(classrooms::class);
    }


   
    //
}
