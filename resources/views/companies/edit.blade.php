@extends('layouts.app')
@section('title','Edit Company')
@section('content')
  <h3>Edit Company</h3>
  <form method="POST" action="{{ route('companies.update', $company->id) }}">
    @csrf @method('PUT')
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name',$company->name) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" class="form-control" value="{{ old('email',$company->email) }}">
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <input name="address" class="form-control" value="{{ old('address',$company->address) }}">
    </div>
    <button class="btn btn-success">Update</button>
  </form>
@endsection


