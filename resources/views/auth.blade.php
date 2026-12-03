<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Auth - Daraz</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="icon" type="image/png" href="{{ asset('daraz.png') }}">


</head>


<body class="bg-light">

    {{-- Header --}}
    <x-header />


    <div class="container">

        <div class="row justify-content-center align-items-center min-vh-100">

            <div class="col-12 col-sm-10 col-md-8 col-lg-6">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <h2 class="text-center mb-4">
                            Daraz
                        </h2>


                        {{-- Success message --}}

                        @if (session('success'))

                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>

                        @endif


                        {{-- Validation errors --}}

                        @if ($errors->any())

                            <div class="alert alert-danger">

                                <ul class="mb-0">

                                    @foreach ($errors->all() as $error)

                                        <li>
                                            {{ $error }}
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif


                        {{-- Tabs --}}

                        <ul class="nav nav-pills nav-fill mb-4">

                            {{-- Login tab --}}

                            <li class="nav-item">

                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login"
                                    type="button">
                                    Login
                                </button>

                            </li>


                            {{-- Signup tab --}}

                            <li class="nav-item">

                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#signup" type="button">
                                    Sign Up
                                </button>

                            </li>

                        </ul>


                        <div class="tab-content">


                            {{-- ================= LOGIN ================= --}}

                            <div class="tab-pane fade show active" id="login">

                                <form action="/login" method="POST">

                                    @csrf


                                    {{-- Email --}}

                                    <div class="mb-3">

                                        <label for="loginEmail" class="form-label">
                                            Email
                                        </label>

                                        <input type="email" class="form-control" id="loginEmail" name="email"
                                            value="{{ old('email') }}" placeholder="Enter your email" required>

                                    </div>


                                    {{-- Password --}}

                                    <div class="mb-3">

                                        <label for="loginPassword" class="form-label">
                                            Password
                                        </label>

                                        <input type="password" class="form-control" id="loginPassword" name="password"
                                            placeholder="Enter your password" required>

                                    </div>


                                    {{-- Login button --}}

                                    <div class="d-grid">

                                        <button type="submit" class="btn btn-primary">
                                            Login
                                        </button>

                                    </div>

                                </form>

                            </div>


                            {{-- ================= SIGN UP ================= --}}

                            <div class="tab-pane fade" id="signup">

                                <form action="/register" method="POST">

                                    @csrf


                                    {{-- Name --}}

                                    <div class="mb-3">

                                        <label for="name" class="form-label">
                                            Name
                                        </label>

                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name') }}" placeholder="Enter your name" required>

                                    </div>


                                    {{-- Email --}}

                                    <div class="mb-3">

                                        <label for="registerEmail" class="form-label">
                                            Email
                                        </label>

                                        <input type="email" class="form-control" id="registerEmail" name="email"
                                            value="{{ old('email') }}" placeholder="Enter your email" required>

                                    </div>

                                    <div class="mb-3">

                                        <label for="registerUserType" class="form-label">
                                            Select
                                        </label>

                                        <!-- <input type="text" class="form-control" id="registerUserType" name="userType"
                                            value="{{ old('userType') }}" placeholder="" required> -->
                                        <br> <Select id="registerUserType" name="userType" class="w-100">
                                            <option value="buyer">Buyer</option>
                                            <option value="seller">Seller</option>
                                        </Select>

                                    </div>


                                    {{-- Password --}}

                                    <div class="mb-3">

                                        <label for="registerPassword" class="form-label">
                                            Password
                                        </label>

                                        <input type="password" class="form-control" id="registerPassword"
                                            name="password" placeholder="Create a password" required>

                                    </div>


                                    {{-- Confirm Password --}}

                                    <div class="mb-3">

                                        <label for="confirmPassword" class="form-label">
                                            Confirm Password
                                        </label>

                                        <input type="password" class="form-control" id="confirmPassword"
                                            name="password_confirmation" placeholder="Confirm your password" required>

                                    </div>


                                    {{-- Signup button --}}

                                    <div class="d-grid">

                                        <button type="submit" class="btn btn-success">
                                            Create Account
                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- Footer --}}
    <x-footer />


    {{-- Bootstrap JS --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>