<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients_tabel';
    protected $fillable = [
        'fhir_id',
        'first_name',
        'last_name',
        'dob',
        'gender',
        'status'
    ];
}
