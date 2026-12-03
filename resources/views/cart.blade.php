<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Cart - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>
<x-header />

<div class="container my-5">

    <h3>Your Cart ({{ $cartItems->count() }})</h3>

    @if ($cartItems->isEmpty())

        <p>No items added yet.</p>

    @else

        <div class="row row-cols-1 row-cols-md-3 g-4">

            @foreach ($cartItems as $item)

                <div class="col">

                    <div class="card h-100 shadow-sm border-dark">

                        <img src="{{ asset('storage/' . $item['image']) }}" class="card-img-top" alt="{{ $item['name'] }}"
                            style="height: 200px; object-fit: contain; margin-top: 20px;">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $item['name'] }}
                            </h5>

                            <p class="card-text">
                                ${{ $item['price'] }}
                            </p>

                            <p class="card-text">
                                Quantity: {{ $item['pivot']['quantity'] }}
                            </p>

                            <p class="card-text">
                                Subtotal:
                                ${{ $item['price'] * $item['pivot']['quantity'] }}
                            </p>


                            {{-- Quantity buttons --}}

                            <div class="d-flex align-items-center gap-2 mb-3">


                                {{-- Plus --}}
                                <form action="/cart/item/{{ $item['id'] }}/increment" method="POST">
                                    @csrf

                                    <button type="submit" class="btn btn-primary">
                                        +
                                    </button>
                                </form>

                                {{-- Minus --}}
                                <form action="/cart/item/{{ $item['id'] }}/decrement" method="POST">
                                    @csrf

                                    <button type="submit" class="btn btn-secondary">
                                        -
                                    </button>
                                </form>

                            </div>


                            {{-- Remove --}}
                            <form action="/cart/remove/{{ $item['id'] }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Remove
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @endif


    {{-- Total --}}

    <div class="text-center mt-4 p-3 border rounded shadow-sm">

        <h4>
            Total Amount:

            <span class="text-success">
                ${{ $totalAmount }}
            </span>
        </h4>

    </div>


    {{-- Clear Cart --}}

    @if ($cartItems->isNotEmpty())

        <div class="text-center mt-4 d-flex justify-content-center">


            <form action="/payment" method="POST">

                @csrf

                <button type="submit" class="btn btn-info" style="margin-right: 20px;">
                    <a href="/payment" style="text-decoration: none; color: black;">Pay</a>
                </button>

            </form>
            <form action="/cart/clear" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-warning" style="margin-right: 20px;">
                    Clear Cart
                </button>

            </form>
        </div>

    @endif

</div>

<x-footer />