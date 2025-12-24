<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | ERP POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .product-card {
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #0a6f68;
        }

        .zz {
            font-weight: bold;
            color: #66b21e;
        }

        footer {
            margin-top: 60px;
            background: #fff;
            padding: 20px 0;
            text-align: center;
            border-top: 1px solid #ddd;
        }
    </style>
</head>

<body>

    {{-- 🔹 Navbar Section --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/dashboard') }}">🛒 ERP POS</a>
            <div>
                @php
                    $cart = session('cart', []);
                    $cartCount = collect($cart)->sum('qty');
                @endphp

                <a href="{{ route('cart') }}" class="btn btn-outline-dark position-relative">
                    🛒 Your Cart
                    @if ($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

            </div>
            <div class="d-flex">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @else
                    <a href="{{ route('welcome') }}" ></a>
                    <a href="{{ url('dashboard') }}"class="btn btn-primary" ><i
                            class="bi bi-box-seam me-2"></i>Dashboard</a>
                @endguest
            </div>
            

        </div>
    </nav>

    {{-- 🔹 Welcome Header --}}
    <div class="container text-center my-5">
        <h2 class="fw-bold zz ">Welcome to My Shop !</h2>
        <p class="text-dark fw-bold  fs-5">Explore our products and add them to your cart easily.</p>
    </div>

    {{-- 🔹 Product Grid --}}
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">

            {{-- 🔸 Product 1 --}}
            <div class="container mt-5">
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100 shadow-sm">
                                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->name }}" style="height:200px; object-fit:cover;">
                                <div class="card-body text-center">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="text-success fw-semibold">৳ {{ $product->sale_price }}</p>
                                    <a href="{{ route('add.to.cart', $product->id) }}"
                                        class="btn btn-outline-danger fw-bold btn-sm">Add to Cart</a>


                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    {{-- 🔹 Footer --}}
    <footer>
        <p class="mb-0 text-muted">© 2025 ERP POS | All Rights Reserved</p>
    </footer>

</body>

</html>
