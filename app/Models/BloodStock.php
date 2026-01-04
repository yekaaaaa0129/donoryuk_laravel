<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodStock extends Model {
    protected $fillable = ['hospital_id','blood_group','quantity'];

    public function hospital() {
        return $this->belongsTo(Hospital::class);
    }
}

