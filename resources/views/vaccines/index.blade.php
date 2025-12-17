@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vaccines</h5>
    <a href="{{ route('vaccines.create') }}" class="btn btn-primary mb-3">Add Vaccine</a>

    <form method="GET" action="{{ route('vaccines.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search vaccine name or manufacturer">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Name</th><th>Manufacturer</th><th>Type</th><th>Doses Required</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($vaccines as $v)
        <tr>
          <td>{{ $v->VaccineID }}</td>
          <td>{{ $v->Name }}</td>
          <td>{{ $v->Manufacturer }}</td>
          <td>{{ $v->Type }}</td>
          <td>{{ $v->DosesRequired }}</td>
          <td>
            <a href="{{ route('vaccines.show',$v) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('vaccines.edit',$v) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('vaccines.destroy',$v) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">No vaccines found.</td></tr>
        @endforelse
      </tbody>
    </table>
    {{ $vaccines->links() }}
  </div>
</div>
@endsection
