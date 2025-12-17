@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vaccine Details</h5>
    <dl class="row">
      <dt class="col-sm-3">ID</dt>
      <dd class="col-sm-9">{{ $vaccine->VaccineID }}</dd>

      <dt class="col-sm-3">Name</dt>
      <dd class="col-sm-9">{{ $vaccine->Name }}</dd>

      <dt class="col-sm-3">Manufacturer</dt>
      <dd class="col-sm-9">{{ $vaccine->Manufacturer }}</dd>

      <dt class="col-sm-3">Type</dt>
      <dd class="col-sm-9">{{ $vaccine->Type }}</dd>

      <dt class="col-sm-3">Doses Required</dt>
      <dd class="col-sm-9">{{ $vaccine->DosesRequired }}</dd>

      <dt class="col-sm-3">Created At</dt>
      <dd class="col-sm-9">{{ $vaccine->created_at }}</dd>

      <dt class="col-sm-3">Updated At</dt>
      <dd class="col-sm-9">{{ $vaccine->updated_at }}</dd>
    </dl>

    <a href="{{ route('vaccines.edit',$vaccine) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('vaccines.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection
