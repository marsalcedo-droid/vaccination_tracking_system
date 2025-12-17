@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add Doctor</h5>
    <form action="{{ route('doctors.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="Name" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Specialization</label>
        <input type="text" name="Specialization" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Contact Number</label>
        <input type="text" name="ContactNumber" class="form-control">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
