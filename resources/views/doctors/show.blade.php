@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Doctor Details</h5>
    <dl class="row">
      <dt class="col-sm-3">ID</dt>
      <dd class="col-sm-9">{{ $doctor->DoctorID }}</dd>

      <dt class="col-sm-3">Name</dt>
      <dd class="col-sm-9">{{ $doctor->Name }}</dd>

      <dt class="col-sm-3">Specialization</dt>
      <dd class="col-sm-9">{{ $doctor->Specialization }}</dd>

      <dt class="col-sm-3">Contact Number</dt>
      <dd class="col-sm-9">{{ $doctor->ContactNumber }}</dd>

      <dt class="col-sm-3">Created At</dt>
      <dd class="col-sm-9">{{ $doctor->created_at }}</dd>

      <dt class="col-sm-3">Updated At</dt>
      <dd class="col-sm-9">{{ $doctor->updated_at }}</dd>
    </dl>

    <a href="{{ route('doctors.edit',$doctor) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection
