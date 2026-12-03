<div class="container">
    <footer class="py-3 my-4">

        <ul class="nav justify-content-center border-bottom pb-3 mb-3">

            <li class="nav-item">
                <a href="/" class="nav-link px-2 text-body-secondary">
                    Home
                </a>
            </li>

            <li class="nav-item">
                <a href="/about" class="nav-link px-2 text-body-secondary">
                    About
                </a>
            </li>

            <li class="nav-item">
                <a href="/products" class="nav-link px-2 text-body-secondary">
                    Products
                </a>
            </li>
            @if (auth()->check())
             <li class="nav-item">
                <a href="@if (auth()->user()->isAdmin())
                    {{ route('admin', ['name' => auth()->user()->name]) }}
                @elseif (auth()->user()->isSeller())
                            {{ route('seller', ['name' => auth()->user()->name]) }}
                        @elseif (auth()->user()->isBuyer())
                                {{ route('buyer', ['name' => auth()->user()->name]) }}
                            @endif" class="nav-link px-2 text-body-secondary">Profile</a>
            </li>
            @endif
           
            @if (auth()->check() && auth()->user()->isBuyer())
                <li class="nav-item">
                    <a href="/cart" class="nav-link px-2 text-body-secondary">
                        Cart
                    </a>
                </li>
            @endif

        </ul>

        <p class="text-center text-body-secondary">
            © 2026 Company, Inc
        </p>

    </footer>
</div>