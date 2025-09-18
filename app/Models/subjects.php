<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class subjects extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'subject_name',
        'description',
    ];

    public function teachers()
    {
        return $this->hasMany(teachers::class);
    }


}
