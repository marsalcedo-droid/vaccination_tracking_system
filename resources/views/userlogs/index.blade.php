@extends('layouts.app')

@section('content')
<div class="container">
    <h2>User Logs</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Action</th>
                <th>IP</th>
                <th>Details</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->user->name ?? 'Unknown' }}</td>
                    <td>{{ $log->Action }}</td>
                    <td>{{ $log->IP }}</td>
                    <td>{{ $log->Details }}</td>
                    <td>{{ $log->created_at }}</td>
                    <td><a href="{{ route('userlogs.show', $log->id) }}" class="btn btn-sm btn-info">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $logs->links() }}
</div>
@endsection
