<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Sales - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">
</head>
@can('isAdmin')
    <x-header />


    <div class="container my-4">
        <h1>Dashboard</h1>
        <h4>Sales History</h4>
        {{ $sales->links() }}
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">Order Item ID</th>
                    <th scope="col">Seller Name</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Order ID</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Price At Purchase</th>
                    <th scope="col">Total Earning</th>
                    <th scope="col">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td scope="row">{{ $sale['id'] }}</td>
                        <td>{{ $sale['user']['name'] ?? 'Deleted Account' }}</td>
                        <td>{{$sale['product']['name']}}</td>
                        <td>{{$sale['order_id']}}</td>
                        <td>{{ $sale['quantity'] }}</td>
                        <td>{{ $sale['price_at_purchase'] }}</td>
                        <td>{{ $sale['price_at_purchase'] * $sale['quantity'] }}.00</td>
                        <td>{{ \Carbon\Carbon::parse($sale['created_at'])->format('d M Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No sales recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <a href="/dashboard" class="btn btn-secondary">Return to Dashboard</a>
    </div>


    <x-footer />
@endcan