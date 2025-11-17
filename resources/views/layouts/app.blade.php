<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Office Management')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style> /* small page padding */ body{padding:20px;} </style>
</head>
<body>
  <nav class="mb-4">
    <a class="btn btn-outline-primary" href="{{ route('employees.index') }}">Employees</a>
    <a class="btn btn-outline-secondary" href="{{ route('companies.index') }}">Companies</a>
  </nav>

  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script>
    // set CSRF token for AJAX
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
  </script>
  @stack('scripts')
</body>
</html>

