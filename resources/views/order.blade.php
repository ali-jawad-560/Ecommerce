<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Order - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />

@can ('isBuyer')
    <div class="container">
        <h1>Order Details:</h1>

        @forelse ($order_items as $orderItem)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Item :</h5>
                    <p class="card-text"><strong>Product:</strong> {{ $orderItem['product']['name'] }}</p>
                    <p class="card-text"><strong>Quantity:</strong> {{ $orderItem['quantity'] }}</p>
                    <p class="card-text"><strong>Price at Purchase:</strong> ${{ $orderItem['price_at_purchase'] }}</p>
                    <p class="card-text"><strong>Subtotal:</strong> ${{ $orderItem['quantity'] * $orderItem['price_at_purchase'] }}
                    </p>
                </div>
            </div>
        @empty
            <p>No order items found.</p>
        @endforelse
        <a href="/orders" class="btn btn-secondary">Back To Orders</a>
    </div>
@endcan

<x-footer />