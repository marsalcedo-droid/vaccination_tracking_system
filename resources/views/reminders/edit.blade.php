@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Reminder</h5>
    <form action="{{ route('reminders.update',$reminder) }}" method="POST" class="row g-3">
      @csrf @method('PUT')
      <div class="col-md-6">
        <label class="form-label">Health Worker</label>
        <select name="HealthWorkerID" class="form-select">
          @foreach($workers as $w)
            <option value="{{ $w->HealthWorkerID }}" @selected($reminder->HealthWorkerID==$w->HealthWorkerID)>
              {{ $w->Name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Reminder Date</label>
        <input type="date" name="ReminderDate" value="{{ old('ReminderDate',$reminder->ReminderDate) }}" class="form-control">
      </div>
      <div class="col-12">
        <label class="form-label">Message</label>
        <input type="text" name="Message" value="{{ old('Message',$reminder->Message) }}" class="form-control">
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('reminders.index') }}" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
