@extends('layouts.app')
@section('title','Add Company')
@section('content')
  <h3>Add Company</h3>
  <form method="POST" action="{{ route('companies.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <input name="address" class="form-control">
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
@endsection


