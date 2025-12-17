@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Doctor</h5>
    <form action="{{ route('doctors.update',$doctor) }}" method="POST" class="row g-3">
      @csrf @method('PUT')
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="Name" value="{{ old('Name',$doctor->Name) }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Specialization</label>
        <input type="text" name="Specialization" value="{{ old('Specialization',$doctor->Specialization) }}" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Contact Number</label>
        <input type="text" name="ContactNumber" value="{{ old('ContactNumber',$doctor->ContactNumber) }}" class="form-control">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
