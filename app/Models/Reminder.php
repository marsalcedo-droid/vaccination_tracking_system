<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model {
    use HasFactory;

    protected $table = 'reminders';
    protected $primaryKey = 'ReminderID';
    protected $fillable = ['HealthWorkerID','ReminderDate','Message'];

    public function healthWorker() {
        return $this->belongsTo(HealthWorker::class, 'HealthWorkerID', 'HealthWorkerID');
    }
}
