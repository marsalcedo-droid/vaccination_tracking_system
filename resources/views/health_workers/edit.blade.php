@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Health Worker</h5>
    <form action="{{ route('health-workers.update',$healthWorker) }}" method="POST" class="row g-3">
      @csrf
      @method('PUT')

      <div class="col-md-6">
        <label class="form-label">Name</label>
        <input type="text" name="Name" value="{{ old('Name',$healthWorker->Name) }}" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Position</label>
        <input type="text" name="Position" value="{{ old('Position',$healthWorker->Position) }}" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Contact Details</label>
        <input type="text" name="ContactDetails" value="{{ old('ContactDetails',$healthWorker->ContactDetails) }}" class="form-control">
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('health-workers.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
