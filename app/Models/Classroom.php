<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $guarded = [];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function getMajorAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Parse from name: e.g. "X TKJ 1" -> "TKJ"
        $parts = explode(' ', $this->name);
        if (count($parts) >= 2) {
            return $parts[1];
        }
        return 'N/A';
    }

    public function getLevelAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Parse from name: "X TKJ 1" -> "X"
        $parts = explode(' ', $this->name);
        if (count($parts) >= 1) {
            $first = strtoupper($parts[0]);
            if ($first === 'X') {
                return 'X (Sepuluh)';
            } elseif ($first === 'XI') {
                return 'XI (Sebelas)';
            } elseif ($first === 'XII') {
                return 'XII (Duabelas)';
            }
            return $first;
        }
        return '-';
    }
}
