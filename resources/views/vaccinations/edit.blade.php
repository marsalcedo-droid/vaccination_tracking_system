@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Edit Vaccination</h5>
    <form action="{{ route('vaccinations.update',$vaccination) }}" method="POST" class="row g-3">
      @csrf @method('PUT')
      <div class="col-md-6">
        <label class="form-label">Health Worker</label>
        <select name="HealthWorkerID" class="form-select">
          @foreach($workers as $w)
            <option value="{{ $w->HealthWorkerID }}" @selected($vaccination->HealthWorkerID==$w->HealthWorkerID)>
              {{ $w->Name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Vaccine Type</label>
        <input type="text" name