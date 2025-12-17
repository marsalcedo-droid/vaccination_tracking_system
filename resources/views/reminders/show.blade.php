@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Reminder Details</h5>
    <dl class="row">
      <dt class="col-sm-3">ID</dt>
      <dd class="col-sm-9">{{ $reminder->ReminderID }}</dd>

      <dt class="col-sm-3">Health Worker</dt>
      <dd class="col-sm-9">{{ $reminder->healthWorker->Name }}</dd>

      <dt class="col-sm-3">Reminder Date</dt>
      <dd class="col-sm-9">{{ $reminder->ReminderDate }}</dd>

      <dt class="col-sm-3">Message</dt>
      <dd class="col-sm-9">{{ $reminder->Message }}</dd>
    </dl>

    <a href="{{ route('reminders.edit',$reminder) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('reminders.index') }}" class="btn btn-outline-secondary">Back</a>
  </div>
</div>
@endsection
