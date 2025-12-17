@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vaccinations</h5>
    <a href="{{ route('vaccinations.create') }}" class="btn btn-primary mb-3">Add Vaccination</a>

    <form method="GET" action="{{ route('vaccinations.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search vaccine type">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Health Worker</th><th>Vaccine</th><th>Date</th><th>Dose</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($vaccinations as $v)
        <tr>
          <td>{{ $v->VaccinationID }}</td>
          <td>{{ $v->healthWorker->Name }}</td>
          <td>{{ $v->VaccineType }}</td>
          <td>{{ $v->VaccinationDate }}</td>
          <td>{{ $v->DoseNumber }}</td>
          <td>
            <a href="{{ route('vaccinations.show',$v) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('vaccinations.edit',$v) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('vaccinations.destroy',$v) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted">No vaccination records found.</td></tr>
        @endforelse
      </tbody>
    </table>
    {{ $vaccinations->links() }}
  </div>
</div>
@endsection
