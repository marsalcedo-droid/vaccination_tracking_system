<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\HealthWorker;
use App\Models\Vaccine;
use App\Models\Batch;
use App\Models\Reminder;
use App\Models\Vaccination;
use App\Models\UserLog;

class DashboardController extends Controller {
    public function index() {
        return view('dashboard.index', [
            'usersCount' => User::count(),
            'doctorsCount' => Doctor::count(),
            'healthWorkersCount' => HealthWorker::count(),
            'vaccinesCount' => Vaccine::count(),
            'batchesCount' => Batch::count(),
            'remindersCount' => Reminder::count(),
            'vaccinationsCount' => Vaccination::count(),
            'userLogsCount' => UserLog::count(),
        ]);
    }
}
