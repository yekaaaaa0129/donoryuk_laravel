<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
    'fullname',
    'nik',
    'birthdate',
    'gender',
    'blood_group',
    'rhesus',
    'phone',
    'email',
    'address',
    'last_donor_date',
    'hospital_id',
    'preferred_time',
    'status',
];

public function hospital()
{
    return $this->belongsTo(Hospital::class);
}

}
