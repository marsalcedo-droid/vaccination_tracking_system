<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model {
    use HasFactory;

    protected $table = 'vaccinations';
    protected $primaryKey = 'VaccinationID';
    protected $fillable = [
        'HealthWorkerID',
        'VaccineType',
        'VaccinationDate',
        'DoseNumber',
    ];

    public function healthWorker() {
        return $this->belongsTo(HealthWorker::class, 'HealthWorkerID', 'HealthWorkerID');
    }
}
