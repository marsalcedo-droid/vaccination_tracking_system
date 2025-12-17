@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Doctors</h5>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary mb-3">Add Doctor</a>

    <form method="GET" action="{{ route('doctors.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or specialization">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Specialization</th><th>Contact</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($doctors as $d)
        <tr>
          <td>{{ $d->DoctorID }}</td>
          <td>{{ $d->Name }}</td>
          <td>{{ $d->Specialization }}</td>
          <td>{{ $d->ContactNumber }}</td>
          <td>
            <a href="{{ route('doctors.show',$d) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('doctors.edit',$d) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('doctors.destroy',$d) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">No doctors found.</td></tr>
        @endforelse
      </tbody>
    </table>
    {{ $doctors->links() }}
  </div>
</div>
@endsection
