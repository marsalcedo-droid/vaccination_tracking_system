@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add Vaccine</h5>
    <form action="{{ route('vaccines.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="Name" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Manufacturer</label>
        <input type="text" name="Manufacturer" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Type</label>
        <input type="text" name="Type" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Doses Required</label>
        <input type="number" name="DosesRequired" class="form-control" value="2" required>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('vaccines.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
