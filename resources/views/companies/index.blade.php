@extends('layouts.app')
@section('title','Companies')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Companies</h3>
    <a href="{{ route('companies.create') }}" class="btn btn-primary">Add Company</a>
  </div>

  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Address</th><th>Actions</th></tr></thead>
    <tbody>
      @foreach($companies as $c)
        <tr>
          <td>{{ $c->id }}</td>
          <td>{{ $c->name }}</td>
          <td>{{ $c->email }}</td>
          <td>{{ $c->address }}</td>
          <td>
            <a href="{{ route('companies.edit', $c->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('companies.destroy', $c->id) }}" method="POST" style="display:inline-block">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('Delete company?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection

