<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Dashboard - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>
@can ('isAdmin')
<x-header />


    <div class="container">
        <h1>Dashboard</h1>
        <p>Admin controls</p>
    </div>
    <div class="container">
        <a href="/dashboard-users" class="btn btn-info">Users</a>
        <a href="/dashboard-products" class="btn btn-info">Products</a>
        <a href="/dashboard-sales" class="btn btn-info">Sales</a>
        <br>
        <a href="/admin/{{ auth()->user()->name }}" class="btn btn-secondary mt-3">Back To Profile</a>
    </div>
    


<x-footer />
@endcan