<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Admin - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>

<x-header />

<div class="container my-5">
    <h2>Edit Product: {{ $product['name'] }}</h2>

    <form action="/seller/{{ auth()->user()->name }}/update/{{ $product['id'] }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="sellerProduct" class="form-label">Product Name</label>
            <input type="text" class="form-control" name="sellerProduct" value="{{ old('sellerProduct', $product['name']) }}" required>
        </div>

        <div class="mb-3">
            <label for="sellerProductPrice" class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" name="sellerProductPrice" value="{{ old('sellerProductPrice', $product['price']) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/' . $product['image']) }}" alt="{{ $product['name'] }}" style="height: 100px;">
        </div>

        <div class="mb-3">
            <label for="sellerProductImage" class="form-label">Change Image (Optional)</label>
            <input type="file" class="form-control" name="sellerProductImage">
        </div>

        <button type="submit" class="btn btn-success">Update Product</button>
        <a href="/seller/{{ auth()->user()->name }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<x-footer />