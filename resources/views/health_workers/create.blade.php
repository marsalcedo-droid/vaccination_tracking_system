@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add Health Worker</h5>
    <form action="{{ route('health-workers.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="Name" value="{{ old('Name') }}" class="form-control">
        @error('Name') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Position</label>
        <input type="text" name="Position" value="{{ old('Position') }}" class="form-control">
        @error('Position') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-md-6">
        <label class="form-label">Contact Details</label>
        <input type="text" name="ContactDetails" value="{{ old('ContactDetails') }}" class="form-control">
        @error('ContactDetails') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('health-workers.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
