@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Vaccine</h5>
    <form action="{{ route('vaccines.update',$vaccine) }}" method="POST" class="row g-3">
      @csrf @method('PUT')
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="Name" value="{{ old('Name',$vaccine->Name) }}" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Manufacturer</label>
        <input type="text" name="Manufacturer" value="{{ old('Manufacturer',$vaccine->Manufacturer) }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Type</label>
        <input type="text" name="Type" value="{{ old('Type',$vaccine->Type) }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Doses Required</label>
        <input type="number" name="DosesRequired" value="{{ old('DosesRequired',$vaccine->DosesRequired) }}" class="form-control" required>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('vaccines.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
