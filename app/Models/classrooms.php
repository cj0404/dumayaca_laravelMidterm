<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class classrooms extends Model
{
    protected $fillable = [
        'room_name',
        'capacity',
    
    ];

    public function teachers()
    {
        return $this->belongsTo(teachers::class);
    }
    //
}
