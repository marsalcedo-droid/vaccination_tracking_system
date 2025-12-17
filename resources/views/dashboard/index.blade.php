@extends('layouts.app')
@section('content')
<div class="row">
  <!-- Users -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Users</h5>
        <p class="display-6">{{ $usersCount }}</p>
        <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
  <!-- Doctors -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Doctors</h5>
        <p class="display-6">{{ $doctorsCount }}</p>
        <a href="{{ route('doctors.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
  <!-- Health Workers -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Health Workers</h5>
        <p class="display-6">{{ $healthWorkersCount }}</p>
        <a href="{{ route('health-workers.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
  <!-- Patients -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Patients</h5>
        <p class="display-6">{{ $patientsCount }}</p>
        <a href="{{ route('patients.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <!-- Vaccines -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Vaccines</h5>
        <p class="display-6">{{ $vaccinesCount }}</p>
        <a href="{{ route('vaccines.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
  <!-- Batches -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Batches</h5>
        <p class="display-6">{{ $batchesCount }}</p>
        <a href="{{ route('batches.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
  <!-- Reminders -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Reminders</h5>
        <p class="display-6">{{ $remindersCount }}</p>
        <a href="{{ route('reminders.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
  <!-- Vaccinations -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">Vaccinations</h5>
        <p class="display-6">{{ $vaccinationsCount }}</p>
        <a href="{{ route('vaccinations.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <!-- User Logs -->
  <div class="col-md-3">
    <div class="card text-center">
      <div class="card-body">
        <h5 class="card-title">User Logs</h5>
        <p class="display-6">{{ $userLogsCount }}</p>
        <a href="{{ route('userlogs.index') }}" class="btn btn-primary btn-sm">View</a>
      </div>
    </div>
  </div>
</div>
@endsection
