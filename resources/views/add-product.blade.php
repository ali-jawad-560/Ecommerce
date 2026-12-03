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
        <h1>Add New Product</h1>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="/seller/{{ auth()->user()->name }}/add-product" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">

                <label for="sellerProduct" class="form-label">
                    Product name
                </label>

                <input type="text" class="form-control" name="sellerProduct" value="" placeholder="Enter your product name"
                    required>

            </div>
            <div class="mb-3">

                <label for="sellerProductPrice" class="form-label">
                    Product price
                </label>

                <input type="number" class="form-control" name="sellerProductPrice" value=""
                    placeholder="Enter your product price" required>

            </div>
            <div class="mb-3">

                <label for="sellerProductImage" class="form-label">
                    Product image
                </label>

                <input type="file" accept=".jpg, .jpeg, .png" class="form-control" name="sellerProductImage" value=""
                    placeholder="Enter your product name" required>

            </div>
            <button class="btn btn-danger" type="submit">
                Add Product
            </button>
        </form>
        <a href="/seller/{{ auth()->user()->name}}" class="btn btn-secondary">Return To Profile</a>
    </div>
@endcan

<x-footer />