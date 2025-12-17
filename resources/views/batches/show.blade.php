@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Batch Details</h5>
    <dl class="row">
      <dt class="col-sm-3">ID</dt>
      <dd class="col-sm-9">{{ $batch->BatchID }}</dd>

      <dt class="col-sm-3">Batch Code</dt>
      <dd class="col-sm-9">{{ $batch->BatchCode }}</dd>

      <dt class="col-sm-3">Vaccine Type</dt>
      <dd class="col-sm-9">{{ $batch->VaccineType }}</dd>

      <dt class="col-sm-3">Quantity</dt>
      <dd class="col-sm-9">{{ $batch->Quantity }}</dd>

      <dt class="col-sm-3">Arrival Date</dt>
      <dd class="col-sm-9">{{ $batch->ArrivalDate }}</dd>

      <dt class="col-sm-3">Expiry Date</dt>
      <dd class="col-sm-9">{{ $batch->ExpiryDate }}</dd>

      <dt class="col-sm-3">Created At</dt>
      <dd class="col-sm-9">{{ $batch->created_at }}</dd>

      <dt class="col-sm-3">Updated At</dt>
      <dd class="col-sm-9">{{ $batch->updated_at }}</dd>
    </dl>

    <a href="{{ route('batches.edit',$batch) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('batches.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection
