<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vaccine extends Model {
    protected $table = 'vaccines';
    protected $primaryKey = 'VaccineID';
    protected $fillable = ['Name','Manufacturer','Type','DosesRequired'];
}
