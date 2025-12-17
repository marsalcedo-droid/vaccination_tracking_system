@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Dashboard</h5>
    <p>Welcome, {{ auth()->user()->name }}!</p>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button class="btn btn-danger">Logout</button>
    </form>
  </div>
</div>
@endsection
