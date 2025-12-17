@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Log Details</h2>
    <ul class="list-group">
        <li class="list-group-item"><strong>User:</strong> {{ $log->user->name ?? 'Unknown' }}</li>
        <li class="list-group-item"><strong>Action:</strong> {{ $log->Action }}</li>
        <li class="list-group-item"><strong>IP:</strong> {{ $log->IP }}</li>
        <li class="list-group-item"><strong>Details:</strong> {{ $log->Details }}</li>
        <li class="list-group-item"><strong>Date:</strong> {{ $log->created_at }}</li>
    </ul>
    <a href="{{ route('userlogs.index') }}" class="btn btn-secondary mt-3">Back to Logs</a>
</div>
@endsection
