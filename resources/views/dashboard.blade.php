<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    @yield('styles')
</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
        <div class="container-fluid bg-success">
            <a class="navbar-brand fw-bold h5 fs-4" href="/dashBoard">
                <i class="bi bi-speedometer2 h2 me-2"></i> Dashboard
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-semibold" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('users.index') }}">About</a>
                    </li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('gallery.index') }}">Profile Images</a></li>

                    @auth

                        <li class="nav-item ms-3">
                            <button type="button" class="btn  d-flex align-items-center"
                                data-bs-toggle="modal" data-bs-target="#profileModal">
                                @if (Auth::user()->photo !== null)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="rounded-circle me-2"
                                        alt="profile photo" width="40">
                                @else
                                    <img src="https://placehold.co/40" class="rounded-circle me-2" alt="profile photo">
                                @endif
                            </button>
                        </li>
                    @endauth

                    @guest
                        <li class="nav-item ms-3">
                            <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-wrapper d-flex">

        <div class="sidebar">
            <ul class="list-unstyled mt-4">
                <li class="mb-2"><a href="{{ route('users.index') }}" class="side-link"><i
                            class="bi bi-people-fill me-2"></i>Users</a>
                </li>
                <li class="mb-2"><a href="{{ route('roles.index') }}" class="side-link"><i
                            class="bi bi-lock-fill me-2"></i>Roles</a></li>
                <li class="mb-2"><a href="{{ route('categories.index') }}" class="side-link"><i
                            class="bi bi-grid-fill me-2"></i>Categories</a></li>
                <li class="mb-2"><a href="{{ route('products.index') }}" class="side-link"><i
                            class="bi bi-box-seam me-2"></i>Products</a>
                </li>
                <li class="mb-2"><a href="{{ route('units.index') }}" class="side-link"><i
                            class="bi bi-box-seam me-2"></i>Units</a>
                </li>
                <li class="mb-2"><a href="{{ route('purchases.index') }}" class="side-link"><i
                            class="bi bi-basket-fill me-2"></i>Purchases</a></li>

                <li class="mb-2"><a href="{{ route('purchases.items') }}" class="side-link"><i
                            class="bi bi-basket-fill me-2"></i>Purchase-Item</a></li>

                <li class="mb-2"><a href="#" class="side-link"><i
                            class="bi bi-receipt-cutoff me-2"></i>Sales</a></li>

                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-people me-2"></i>Customers</a>
                </li>
                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-truck me-2"></i>Suppliers</a>
                </li>
                <li class="mb-2"><a href="{{ route('invoices.report') }}" class="side-link"><i class="bi bi-receipt me-2"></i>purchase Invoices</a>
    
                </li>
                <li class="mb-2"><a href="{{ route('gallery.create') }}" class="side-link"><i class="bi bi-image me-2"></i>Gallery</a>
                </li>
            </ul>
        </div>

        <div class="content-area">
            @yield('content')
        </div>
    </div>


    @auth
        <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title fw-bold" id="profileModalLabel">
                            <i class="bi bi-person-lines-fill me-2"></i> User Profile
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-center">
                         @if (Auth::user()->photo !== null)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="rounded-circle me-2"
                                        alt="profile photo" width="100">
                                @else
                                    <img src="https://placehold.co/100" class="rounded-circle me-2" alt="profile photo">
                                @endif

                        <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                        <p class="text-muted">{{ Auth::user()->role->name ?? 'User' }}</p>

                        <ul class="list-group list-group-flush text-start">
                            <li class="list-group-item"><i class="bi bi-envelope-fill me-2 text-info"></i>
                                {{ Auth::user()->email }}</li>
                            <li class="list-group-item"><i class="bi bi-calendar-check-fill me-2 text-info"></i>
                                Joined: {{ Auth::user()->created_at->format('M Y') }}
                            </li>
                        </ul>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>


                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth

    <script src="{{ asset('assets/js/bootstrap.bundle.js') }}"></script>
    @yield('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
        });
    </script>

</body>

</html>
