@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add Batch</h5>
    <form action="{{ route('batches.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Batch Code</label>
        <input type="text" name="BatchCode" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Vaccine Type</label>
        <input type="text" name="VaccineType" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Quantity</label>
        <input type="number" name="Quantity" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Arrival Date</label>
        <input type="date" name="ArrivalDate" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Expiry Date</label>
        <input type="date" name="ExpiryDate" class="form-control">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('batches.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
