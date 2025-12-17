@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Health Workers</h5>
    <a href="{{ route('health-workers.create') }}" class="btn btn-primary mb-3">Add Health Worker</a>

    <form method="GET" action="{{ route('health-workers.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or position">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Position</th><th>Contact</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($workers as $w)
        <tr>
          <td>{{ $w->HealthWorkerID }}</td>
          <td><a href="{{ route('health-workers.show',$w) }}">{{ $w->Name }}</a></td>
          <td>{{ $w->Position }}</td>
          <td>{{ $w->ContactDetails }}</td>
          <td>
            <a href="{{ route('health-workers.edit',$w) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('health-workers.destroy',$w) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">No health workers found.</td></tr>
        @endforelse
      </tbody>
    </table>

    {{ $workers->links() }}
  </div>
</div>
@endsection
