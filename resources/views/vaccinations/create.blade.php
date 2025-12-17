@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add Vaccination</h5>
    <form action="{{ route('vaccinations.store') }}" method="POST" class="row g-3">
      @csrf

      <!-- Patient -->
      <div class="col-md-6">
        <label class="form-label">Patient</label>
        <select name="PatientID" class="form-select" required>
          @foreach($patients as $p)
            <option value="{{ $p->PatientID }}">{{ $p->Name }}</option>
          @endforeach
        </select>
      </div>

      <!-- Vaccine -->
      <div class="col-md-6">
        <label class="form-label">Vaccine</label>
        <select name="VaccineID" class="form-select" required>
          @foreach($vaccines as $v)
            <option value="{{ $v->VaccineID }}">{{ $v->Name }}</option>
          @endforeach
        </select>
      </div>

      <!-- Batch -->
      <div class="col-md-6">
        <label class="form-label">Batch</label>
        <select name="BatchID" class="form-select">
          <option value="">-- Optional --</option>
          @foreach($batches as $b)
            <option value="{{ $b->BatchID }}">{{ $b->BatchCode }}</option>
          @endforeach
        </select>
      </div>

      <!-- Doctor -->
      <div class="col-md-6">
        <label class="form-label">Doctor</label>
        <select name="DoctorID" class="form-select">
          <option value="">-- Optional --</option>
          @foreach($doctors as $d)
            <option value="{{ $d->DoctorID }}">{{ $d->Name }}</option>
          @endforeach
        </select>
      </div>

      <!-- Health Worker -->
      <div class="col-md-6">
        <label class="form-label">Health Worker</label>
        <select name="HealthWorkerID" class="form-select">
          <option value="">-- Optional --</option>
          @foreach($healthWorkers as $w)
            <option value="{{ $w->HealthWorkerID }}">{{ $w->Name }}</option>
          @endforeach
        </select>
      </div>

      <!-- Date -->
      <div class="col-md-6">
        <label class="form-label">Vaccination Date</label>
        <input type="date" name="VaccinationDate" class="form-control" required>
      </div>

      <!-- Dose -->
      <div class="col-md-6">
        <label class="form-label">Dose Number</label>
        <input type="text" name="DoseNumber" class="form-control" required>
      </div>

      <!-- Notes -->
      <div class="col-md-12">
        <label class="form-label">Notes</label>
        <textarea name="Notes" class="form-control"></textarea>
      </div>

      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('vaccinations.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
