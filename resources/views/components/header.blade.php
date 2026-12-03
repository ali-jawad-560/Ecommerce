<div class="container-fluid sticky-top" style="background-color: grey;">

    <header class="d-flex flex-wrap justify-content-center pt-3" style="padding-bottom: 0px;">

        {{-- Logo --}}
        <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">

            <span class="fs-4" style="color: whitesmoke;padding-bottom: 20px">
                Daraz
            </span>

        </a>


        <ul class="nav nav-pills">

            <x-search />

            {{-- Home --}}
            <li class="nav-item">
                <a href="/" class="nav-link" style="color: whitesmoke;">
                    Home
                </a>
            </li>


            {{-- About --}}
            <li class="nav-item">
                <a href="/about" class="nav-link" style="color: whitesmoke;">
                    About
                </a>
            </li>


            {{-- Products --}}
            <li class="nav-item">
                <a href="/products" class="nav-link" style="color: whitesmoke;">
                    Products
                </a>
            </li>


            @if (auth()->check())
                @if (auth()->user()->isBuyer())






                    <li class="nav-item" style="padding-top: 4px;">

                        <a href="/cart" class="nav-link" style="color: whitesmoke;">

                            <i class="bi bi-cart position-relative">

                                @if (auth()->check())



                                    @php
                                        $cartCount = auth()->user()->products->sum('pivot.quantity');
                                    @endphp

                                    @if ($cartCount > 0)

                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary"
                                            style="font-size: 0.7rem;">
                                            {{ $cartCount }}
                                        </span>

                                    @endif
                                @endif

                            </i>

                        </a>

                    </li>

                @endif  
            @else

                {{-- Login --}}
                <li class="nav-item">
                    <a href="/auth" class="nav-link" style="color: whitesmoke;">
                        Login
                    </a>
                </li>

            @endif
            @if (auth()->check())
                <div class="dropdown text-end mt-2 mb-2"> <a href=""
                        class="d-block link-body-emphasis text-decoration-none" data-bs-toggle="dropdown"
                        aria-expanded="false"> <i class="bi bi-person fs-4" style="color: whitesmoke"></i> </a>
                    <ul class="dropdown-menu text-small mt-4">
                        <li><a class="dropdown-item" href="@if (auth()->user()->isAdmin())
                            {{ route('admin', ['name' => auth()->user()->name]) }}
                        @elseif (auth()->user()->isSeller())
                                {{ route('seller', ['name' => auth()->user()->name]) }}
                            @elseif (auth()->user()->isBuyer())
                                    {{ route('buyer', ['name' => auth()->user()->name]) }}
                                @endif">Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="/logout" method="POST">

                                @csrf

                                <button type="submit" class="dropdown-item">
                                    Logout
                                </button>

                            </form>
                        </li>
                    </ul>
                </div>
            @endif
        </ul>

    </header>

</div>