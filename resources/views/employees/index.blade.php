@extends('layouts.app')
@section('title','Employees')
@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Employees</h3>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">Add Employee</a>
  </div>

  <div class="mb-3">
    <select id="filter_company" class="form-select w-25">
      <option value="">Filter by Company</option>
      @foreach($companies as $c)
        <option value="{{ $c->id }}">{{ $c->name }}</option>
      @endforeach
    </select>
  </div>

  <table id="empTable" class="table table-bordered display" style="width:100%">
    <thead>
      <tr>
        <th>Name</th><th>Email</th><th>Position</th><th>Company</th><th>Manager</th><th>Country</th><th>Actions</th>
      </tr>
    </thead>
  </table>
@endsection

@push('scripts')
<script>
$(function(){
  const table = $('#empTable').DataTable({
    ajax: {
      url: "{{ route('employees.data') }}",
      data: function(d){
        d.company_id = $('#filter_company').val();
      }
    },
    columns: [
      { data: 'name' },
      { data: 'email' },
      { data: 'position' },
      { data: 'company' },
      { data: 'manager' },
      { data: 'country' },
      {
        data: 'id',
        orderable: false,
        searchable: false,
        render: function(id){
          return `
            <a href="/employees/${id}/edit" class="btn btn-sm btn-warning me-1">Edit</a>
            <button class="btn btn-sm btn-danger delete-btn" data-id="${id}">Delete</button>
          `;
        }
      }
    ],
    pageLength: 10
  });

  $('#filter_company').on('change', function(){ table.ajax.reload(); });

  // Delete using AJAX
  $(document).on('click', '.delete-btn', function(){
    const id = $(this).data('id');
    if (!confirm('Delete this employee?')) return;
    $.ajax({
      url: '/employees/' + id,
      type: 'DELETE',
      success: function(res){
        table.ajax.reload();
      },
      error: function(xhr){
        alert('Delete failed');
      }
    });
  });
});
</script>
@endpush
