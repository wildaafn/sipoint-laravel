<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function violationRecords()
    {
        return $this->hasMany(ViolationRecord::class);
    }

    public function letters()
    {
        return $this->hasMany(Letter::class);
    }
}
