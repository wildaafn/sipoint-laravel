<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViolationCategory extends Model
{
    protected $guarded = [];

    public function violationRecords()
    {
        return $this->hasMany(ViolationRecord::class, 'violation_category_id');
    }
}
