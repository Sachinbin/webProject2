@extends('layouts.app')
@section('title','Edit Employee')
@section('content')
  <h3>Edit Employee</h3>

  <form method="POST" action="{{ route('employees.update', $employee->id) }}">
    @csrf @method('PUT')

    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name',$employee->name) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" value="{{ old('email',$employee->email) }}" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Position</label>
      <input name="position" class="form-control" value="{{ old('position',$employee->position) }}">
    </div>

    <div class="mb-3">
      <label class="form-label">Company</label>
      <select name="company_id" class="form-select">
        <option value="">-- Select Company --</option>
        @foreach($companies as $c)
          <option value="{{ $c->id }}" {{ $employee->company_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Manager</label>
      <select name="manager_id" class="form-select">
        <option value="">-- None --</option>
        @foreach($employees as $e)
          <option value="{{ $e->id }}" {{ $employee->manager_id == $e->id ? 'selected' : '' }}>{{ $e->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Country</label>
      <select id="country" name="country" class="form-select">
        <option value="">-- Select Country --</option>
      </select>
    </div>

    <button class="btn btn-success">Update</button>
  </form>
@endsection

@push('scripts')
<script>
$(function(){
  // load countries; preselect if editing
  const selected = "{{ old('country', $employee->country) }}";
  $.getJSON('/data/countries.json', function(data){
    data.forEach(c => {
      const sel = (c.code === selected) ? 'selected' : '';
      $('#country').append(`<option value="${c.code}" ${sel}>${c.name}</option>`);
    });
  });
});
</script>
@endpush
