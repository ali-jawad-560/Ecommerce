<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Search - Daraz</title>
    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">

</head>
<x-header />
@if(isset($error))
    <div class="alert alert-danger">
        {{ $error }}
    </div>
@endif
<div class="container my-4">
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @if (auth()->check())
            @if (auth()->user()->isSeller())
                @foreach ($searchedProducts as $searchedProduct)
                    @if (auth()->user()->name === $searchedProduct['user']['name'])

                        <div class="col">
                            <div class="card h-80 shadow-sm">
                                <img src="{{ asset('storage/' . $searchedProduct['image']) }}" alt="{{ $searchedProduct['name'] }}"
                                    class="card-img-top" />
                                <div class="card-body">
                                    <h5 class="card-title">{{ $searchedProduct['name'] }}</h5>
                                    <p class="card-text">${{ $searchedProduct['price'] }}</p>
                                    <p class="card-text">{{ $searchedProduct['user']['name'] }}</p>

                                    <form action="/seller/{{ auth()->user()->name }}/remove/{{ $searchedProduct['id'] }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger">
                                            Remove Product
                                        </button>
                                    </form>


                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach


            @elseif (auth()->check() && auth()->user()->isBuyer())
                @foreach ($searchedProducts as $searchedProduct)

                    <div class="col">
                        <div class="card h-80 shadow-sm">
                            <img src="{{ asset('storage/' . $searchedProduct['image']) }}" alt="{{ $searchedProduct['name'] }}"
                                class="card-img-top" />
                            <div class="card-body">
                                <h5 class="card-title">{{ $searchedProduct['name'] }}</h5>
                                <p class="card-text">${{ $searchedProduct['price'] }}</p>
                                <p class="card-text">{{ $searchedProduct['user']['name'] }}</p>
                                <form action="@if (auth()->check()) /cart/add/{{ $searchedProduct['id'] }}
                                @else /auth
                                            @endif" method="POST">
                                    @csrf

                                    <button type="submit" class="btn btn-success">
                                        Add to Cart
                                    </button>

                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach

            @elseif (auth()->user()->isAdmin())

                @foreach ($searchedProducts as $searchedProduct)

                    <div class="col">
                        <div class="card h-80 shadow-sm">
                            <img src="{{ asset('storage/' . $searchedProduct['image']) }}" alt="{{ $searchedProduct['name'] }}"
                                class="card-img-top" />
                            <div class="card-body">
                                <h5 class="card-title">{{ $searchedProduct['name'] }}</h5>
                                <p class="card-text">${{ $searchedProduct['price'] }}</p>
                                <p class="card-text">{{ $searchedProduct['user']['name'] }}</p>

                                <form action="/seller/{{ auth()->user()->name }}/remove/{{ $searchedProduct['id'] }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Remove Product
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                @endforeach

            @endif

        @else

            @foreach ($searchedProducts as $searchedProduct)

                <div class="col">
                    <div class="card h-80 shadow-sm">
                        <img src="{{ asset('storage/' . $searchedProduct['image']) }}" alt="{{ $searchedProduct['name'] }}"
                            class="card-img-top" />
                        <div class="card-body">
                            <h5 class="card-title">{{ $searchedProduct['name'] }}</h5>
                            <p class="card-text">${{ $searchedProduct['price'] }}</p>
                            <p class="card-text">{{ $searchedProduct['user']['name'] }}</p>
                            <form action="@if (auth()->check()) /cart/add/{{ $searchedProduct['id'] }}
                            @else /auth
                                    @endif" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-success">
                                    Add to Cart
                                </button>

                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

        @endif

    </div>
</div>
<x-footer />