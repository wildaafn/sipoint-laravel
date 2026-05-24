<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($student) {
            // Delete all related records when student is deleted
            $student->violationRecords()->delete();
            $student->letters()->delete();
            $student->counselings()->delete();
        });
    }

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

    public function counselings()
    {
        return $this->hasMany(Counseling::class);
    }
}
