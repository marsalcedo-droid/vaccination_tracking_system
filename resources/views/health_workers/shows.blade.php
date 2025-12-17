@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Health Worker Details</h5>
    <dl class="row">
      <dt class="col-sm-3">ID</dt>
      <dd class="col-sm-9">{{ $worker->HealthWorkerID }}</dd>

      <dt class="col-sm-3">Name</dt>
      <dd class="col-sm-9">{{ $worker->Name }}</dd>

      <dt class="col-sm-3">Position</dt>
      <dd class="col-sm-9">{{ $worker->Position }}</dd>

      <dt class="col-sm-3">Contact Details</dt>
      <dd class="col-sm-9">{{ $worker->ContactDetails }}</dd>
    </dl>

    <a href="{{ route('health-workers.edit',$worker) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('health-workers.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection
