<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Sale Details - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">
</head>

<x-header />

@can('isSeller')
    <div class="container my-4">
        <h1>Order #{{ $sale['id'] }} Sold Items</h1>
        <p class="text-muted">Buyer: <strong>{{ $sale['user']['name'] ?? 'Deleted Account' }}</strong></p>

        @forelse ($sold_items as $soldItem)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <p class="card-title"><strong>Product: </strong>{{ $soldItem['product']['name'] ?? 'Deleted Product' }}</p>
                    <p class="card-text"><strong>Quantity Sold:</strong> {{ $soldItem['quantity'] }}</p>
                    <p class="card-text"><strong>Unit Price:</strong> ${{ $soldItem['price_at_purchase'] }}</p>
                    <p class="card-text">
                        <strong>Total Earnings:</strong> ${{ $soldItem['quantity'] * $soldItem['price_at_purchase'] }}.00
                    </p>
                </div>
            </div>
        @empty
            <p>No items found for this seller in this order.</p>
        @endforelse

        <a href="/seller/sales/orders" class="btn btn-secondary">Back to Sales History</a>
    </div>
@endcan

<x-footer />