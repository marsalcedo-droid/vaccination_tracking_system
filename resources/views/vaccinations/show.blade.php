@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vaccination Details</h5>
    <dl class="row">
      <dt class="col-sm-3">ID</dt>
      <dd class="col-sm-9">{{ $vaccination->VaccinationID }}</dd>

      <dt class="col-sm-3">Health Worker</dt>
      <dd class="col-sm-9">{{ $vaccination->healthWorker->Name }}</dd>

      <dt class="col-sm-3">Vaccine Type</dt>
      <dd class="col-sm-9">{{ $vaccination->VaccineType }}</dd>

      <dt class="col-sm-3">Vaccination Date</dt>
      <dd class="col-sm-9">{{ $vaccination->VaccinationDate }}</dd>

      <dt class="col-sm-3">Dose Number</dt>
      <dd class="col-sm-9">{{ $vaccination->DoseNumber }}</dd>
    </dl>

    <a href="{{ route('vaccinations.edit',$vaccination) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('vaccinations.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection
