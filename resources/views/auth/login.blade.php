@extends('layouts.app')
@section('content')
<div class="card col-md-6 mx-auto">
  <div class="card-body">
    <h5 class="card-title">Login</h5>
    <form action="{{ route('login.store') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary">Login</button>
      <a href="{{ route('register') }}" class="btn btn-outline-secondary">Register</a>
    </form>
  </div>
</div>
@endsection
