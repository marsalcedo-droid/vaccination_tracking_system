@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Vaccine Batches</h5>
    <a href="{{ route('batches.create') }}" class="btn btn-primary mb-3">Add Batch</a>

    <form method="GET" action="{{ route('batches.index') }}" class="row g-2 mb-3">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search batch code or vaccine type">
      </div>
      <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Search</button>
      </div>
    </form>

    <table class="table table-bordered">
      <thead>
        <tr>
          <th>ID</th><th>Batch Code</th><th>Vaccine Type</th><th>Quantity</th><th>Arrival</th><th>Expiry</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($batches as $b)
        <tr>
          <td>{{ $b->BatchID }}</td>
          <td>{{ $b->BatchCode }}</td>
          <td>{{ $b->VaccineType }}</td>
          <td>{{ $b->Quantity }}</td>
          <td>{{ $b->ArrivalDate }}</td>
          <td>{{ $b->ExpiryDate }}</td>
          <td>
            <a href="{{ route('batches.show',$b) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('batches.edit',$b) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('batches.destroy',$b) }}" method="POST" style="display:inline;">
              @csrf @method('DELETE')
              <button class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center text-muted">No batches found.</td></tr>
        @endforelse
      </tbody>
    </table>
    {{ $batches->links() }}
  </div>
</div>
@endsection
