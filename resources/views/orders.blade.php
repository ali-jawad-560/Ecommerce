<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Orders - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />

@can ('isBuyer')
<div class="container">
    <h1>Order History</h1>
    <table class="table table-hover">
        <thead>
            <tr>
                <th scope="col">Order ID</th>
                <th scope="col">User ID</th>
                <th scope="col">Total Amount</th>
                <th scope="col">Shipping Amount</th>
                <th scope="col">Payment Status</th>
                <th scope="col">Date</th>
                <th scope="col">View</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
            <tr>
                <th scope="row">{{ $order['id'] }}</th>
                <td>{{ $order['buyer_id'] }}</td>
                <td>{{ $order['total_amount'] }}</td>
                <td>{{ $order['shipping_amount'] }}</td>
                <td>{{ $order['payment_status'] }}</td>
                <td>{{ $order['created_at'] }}</td>
                <td>
                    <a href="/order/{{ $order['id'] }}" class="btn btn-success">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">No orders yet.</td>
            </tr>
            @endforelse
            {{ $orders->links() }}
        </tbody>
    </table>
    <a href="/buyer/{{ auth()->user()->name }}" class="btn btn-secondary">Return to Profile</a>
</div>
@endcan

<x-footer />