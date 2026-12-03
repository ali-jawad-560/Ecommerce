<div class="container my-4">
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @if (auth()->check())
            @if (auth()->user()->isSeller())
                @foreach ($products as $product)
                    @if (auth()->user()->name === $product['user']['name'])

                        <div class="col">
                            <div class="card h-80 shadow-sm">
                                <img src="{{ asset('storage/' . $product['image']) }}" alt="{{ $product['name'] }}"
                                    class="card-img-top" />
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product['name'] }}</h5>
                                    <p class="card-text">${{ $product['price'] }}</p>
                                    <p class="card-text">{{ $product['user']['name'] }}</p>
                                    <div class="mb-2">
                                        @if ($product['user']['name'] === 'DGN')
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star" style="color: yellow"></i>

                                        @elseif ($product['user']['name'] === 'SparkTech')
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                            <i class="bi bi-star-fill" style="color: yellow"></i>
                                        @endif
                                    </div>

                                    <a href="/seller/{{ auth()->user()->name }}/edit/{{ $product['id'] }}" class="btn btn-success mb-2">
                                        Edit Product
                                    </a>

                                    <form action="/seller/{{ auth()->user()->name }}/remove/{{ $product['id'] }}" method="POST">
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


            @elseif (auth()->user()->isBuyer())
                @foreach ($products as $product)

                    <div class="col">
                        <div class="card h-80 shadow-sm">
                            <img src="{{ asset('storage/' . $product['image']) }}" alt="{{ $product['name'] }}"
                                class="card-img-top" />
                            <div class="card-body">
                                <h5 class="card-title">{{ $product['name'] }}</h5>
                                <p class="card-text">${{ $product['price'] }}</p>
                                <p class="card-text">{{ $product['user']['name'] }}</p>
                                <div class="mb-2">
                                    @if ($product['user']['name'] === 'DGN')
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star" style="color: yellow"></i>

                                    @elseif ($product['user']['name'] === 'SparkTech')
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                    @endif
                                </div>
                                <form action="@if (auth()->check()) /cart/add/{{ $product['id'] }}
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

                @foreach ($products as $product)

                    <div class="col">
                        <div class="card h-80 shadow-sm">
                            <img src="{{ asset('storage/' . $product['image']) }}" alt="{{ $product['name'] }}"
                                class="card-img-top" />
                            <div class="card-body">
                                <h5 class="card-title">{{ $product['name'] }}</h5>
                                <p class="card-text">${{ $product['price'] }}</p>
                                <p class="card-text">{{ $product['user']['name'] }}</p>
                                <div class="mb-2">
                                    @if ($product['user']['name'] === 'DGN')
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star" style="color: yellow"></i>

                                    @elseif ($product['user']['name'] === 'SparkTech')
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                    @endif
                                </div>


                                <form action="/seller/{{ auth()->user()->name }}/remove/{{ $product['id'] }}" method="POST">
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

            @foreach ($products as $product)

                <div class="col">
                    <div class="card h-80 shadow-sm">
                        <img src="{{ asset('storage/' . $product['image']) }}" alt="{{ $product['name'] }}"
                            class="card-img-top" />
                        <div class="card-body">
                            <h5 class="card-title">{{ $product['name'] }}</h5>
                            <p class="card-text">${{ $product['price'] }}</p>
                            <div class="d-flex">
                                <p class="card-text">{{ $product['user']['name'] }}</p>
                                <div class="mb-2 mx-2">
                                    @if ($product['user']['name'] === 'DGN')
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star" style="color: yellow"></i>
    
                                    @elseif ($product['user']['name'] === 'SparkTech')
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                        <i class="bi bi-star-fill" style="color: yellow"></i>
                                    @endif
                                </div>
                            </div>

                            <form action="@if (auth()->check()) /cart/add/{{ $product['id'] }}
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