@extends('layouts.app')
@section('content')
<div class="card col-md-6 mx-auto">
  <div class="card-body">
    <h5 class="card-title">User Registration</h5>
    <form action="{{ route('register.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <button class="btn btn-primary">Register</button>
      <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login</a>
    </form>
  </div>
</div>
@endsection
