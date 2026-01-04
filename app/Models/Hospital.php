<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model {
    protected $fillable = ['name','address','phone','hours','latitude','longitude'];

    public function bloodStocks() {
        return $this->hasMany(BloodStock::class);
    }

    public function donors() {
        return $this->hasMany(Donor::class);
    }

    public function bloodRequests() {
        return $this->hasMany(BloodRequest::class);
    }
}

