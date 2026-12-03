<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Dashboard - Products</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />

@can ('isAdmin')
    <div class="container">
        <h1>Dashboard</h1>
        <h4>Products:</h4>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Image</th>
                    <th scope="col">Seller</th>
                    <th scope="col">Created</th>
                    <th scope="col">Last Updated</th>
                    <th scope="col">Remove</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <th scope="row">{{ $product['id'] }}</th>
                        <td>{{ $product['name'] }}</td>
                        <td>{{ $product['price'] }}</td>
                        <td>{{ $product['image'] }}</td>
                        <td>{{ $product['user']['name'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($product['created_at'])->format('d M Y h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($product['updated_at'])->format('d M Y h:i A') }}</td>
                        <td>
                            <div class="container">
                                <form action="/dashboard/product/{{$product['id']}}/remove" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <div class="mt-3">
            {{ $products->links() }}
        </div>
        </table>
        <a href="/dashboard" class="btn btn-secondary">Return to Dashboard</a>
    </div>

@endcan

<x-footer />