<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthWorker extends Model {
    use HasFactory;

    protected $table = 'health_workers';
    protected $primaryKey = 'HealthWorkerID';
    protected $fillable = ['Name','Position','ContactNumber'];

    public function reminders() {
        return $this->hasMany(Reminder::class, 'HealthWorkerID', 'HealthWorkerID');
    }

    public function vaccinations() {
        return $this->hasMany(Vaccination::class, 'HealthWorkerID', 'HealthWorkerID');
    }
}
