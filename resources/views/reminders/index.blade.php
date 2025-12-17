@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Reminders</h5>
    <a href="{{ route('reminders.create') }}" class="btn btn-primary mb-3">Add Reminder</a>

    <form method="GET" action="{{ route('reminders.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search message">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Health Worker</th><th>Date</th><th>Message</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($reminders as $r)
        <tr>
          <td>{{ $r->ReminderID }}</td>
          <td>{{ $r->healthWorker->Name }}</td>
          <td>{{ $r->ReminderDate }}</td>
          <td>{{ $r->Message }}</td>
          <td>
            <a href="{{ route('reminders.show',$r) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('reminders.edit',$r) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('reminders.destroy',$r) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">No reminders found.</td></tr>
        @endforelse
      </tbody>
    </table>
    {{ $reminders->links() }}
  </div>
</div>
@endsection
