<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Sales - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">
</head>

<x-header />

@can('isSeller')
    <div class="container my-4">
        <h1>Sales History</h1>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">Order ID</th>
                    <th scope="col">Buyer Name</th>
                    <th scope="col">Shipping Amount</th>
                    <th scope="col">Total Amount</th>
                    <th scope="col">Payment Status</th>
                    <th scope="col">Date</th>
                    <th scope="col">View</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td scope="row">{{ $sale['id'] }}</td>
                        <td>@if ($sale['user'] && !$sale['user']->trashed())
                            {{ $sale['user']['name'] }}
                        @else
                                <span class="text-muted">Deleted Account</span>
                            @endif
                        </td>
                        <td>{{$sale['shipping_amount']}}</td>
                        <td>{{$sale['total_amount']}}</td>
                        <td>{{$sale['payment_status']}}</td>
                        <td>{{ $sale['created_at'] }}</td>
                        <td>
                            <a href="/seller/sales/order/{{ $sale['id'] }}" class="btn btn-sm btn-info">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No sales recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $sales->links() }}

        <a href="/seller/{{ auth()->user()->name }}" class="btn btn-secondary">Return to Profile</a>
    </div>
@endcan

<x-footer />