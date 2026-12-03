<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Seller - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />
@can('isSeller')
    <div class="container">
        <h1>Welcome, {{ Auth()->user()->name }}</h1>
        <p class="fw-bold">Total products added: {{ $product_count }}</p>
        <a href="/seller/{{ auth()->user()->name}}/add-product" class="btn btn-info">Add New Product</a>
        <a href="/seller/sales/orders" class="btn btn-primary">Sales Records</a>
    </div>
@endcan

<x-footer />