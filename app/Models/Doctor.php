<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model {
    protected $table = 'doctors';
    protected $primaryKey = 'DoctorID';
    protected $fillable = ['Name','Specialization','ContactNumber'];
}
