@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Add Reminder</h5>
    <form action="{{ route('reminders.store') }}" method="POST" class="row g-3">
      @csrf
      <div class="col-md-6">
        <label class="form-label">Health Worker</label>
        <select name="HealthWorkerID" class="form-select">
          @foreach($workers as $w)
            <option value="{{ $w->HealthWorkerID }}">{{ $w->Name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Reminder Date</label>
        <input type="date" name="ReminderDate" class="form-control">
      </div>
      <div class="col-12">
        <label class="form-label">Message</label>
        <input type="text" name="Message" class="form-control">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('reminders.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
