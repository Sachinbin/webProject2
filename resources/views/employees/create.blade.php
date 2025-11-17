@extends('layouts.app')
@section('title','Add Employee')
@section('content')
  <h3>Add Employee</h3>

  <form method="POST" action="{{ route('employees.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" value="{{ old('email') }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Position</label>
      <input name="position" class="form-control" value="{{ old('position') }}">
    </div>

    <div class="mb-3">
      <label class="form-label">Company</label>
      <select name="company_id" class="form-select">
        <option value="">-- Select Company --</option>
        @foreach($companies as $c)
          <option value="{{ $c->id }}" {{ old('company_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Manager</label>
      <select name="manager_id" class="form-select">
        <option value="">-- None --</option>
        @foreach($employees as $e)
          <option value="{{ $e->id }}" {{ old('manager_id') == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Country</label>
      <select id="country" name="country" class="form-select">
        <option value="">-- Select Country --</option>
      </select>
    </div>

    <button class="btn btn-success">Save</button>
  </form>
@endsection

@push('scripts')
<script>
$(function(){
  // load local countries json
  $.getJSON('/data/countries.json', function(data){
    data.forEach(c => $('#country').append(`<option value="${c.code}">${c.name}</option>`));
  });
});
</script>
@endpush

