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
                    <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('users.index') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="">Contact</a></li>

                    <li class="nav-item ms-3">
                        <button type="button" class="btn btn-outline-dark d-flex align-items-center"
                            data-bs-toggle="modal" data-bs-target="#profileModal">
                            <i class="bi bi-person-circle me-2 fs-5"></i> Profile
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

   
    <div class="main-wrapper d-flex">

      
        <div class="sidebar">
            <ul class="list-unstyled mt-4">
                <li class="mb-2"><a href="{{ route('users.index') }}" class="side-link"><i class="bi bi-people-fill me-2"></i>Users</a></li>
                <li class="mb-2"><a href="{{ route('roles.index') }}" class="side-link"><i class="bi bi-lock-fill me-2"></i>Roles</a></li>
                <li class="mb-2"><a href="/catess" class="side-link"><i class="bi bi-grid-fill me-2"></i>Categories</a></li>
                <li class="mb-2"><a href="/products" class="side-link"><i class="bi bi-box-seam me-2"></i>Products</a></li>
                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-basket-fill me-2"></i>Purchases</a></li>
                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-receipt-cutoff me-2"></i>Sales</a></li>
                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-people me-2"></i>Customers</a></li>
                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-truck me-2"></i>Suppliers</a></li>
                <li class="mb-2"><a href="#" class="side-link"><i class="bi bi-receipt me-2"></i>Invoice</a></li>
            </ul>
        </div>

      
        <div class="content-area">
            @yield('content')
        </div>
    </div>

   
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
                    <img src="https://via.placeholder.com/100" alt="Profile Picture"
                        class="rounded-circle border border-3 border-warning mb-2">
                    <h5 class="fw-bold mb-0">Mina Rahman</h5>
                    <p class="text-muted">Admin</p>
                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item"><i class="bi bi-envelope-fill me-2 text-info"></i> mina@example.com</li>
                        <li class="list-group-item"><i class="bi bi-geo-alt-fill me-2 text-info"></i> Dhaka, Bangladesh</li>
                        <li class="list-group-item"><i class="bi bi-calendar-check-fill me-2 text-info"></i> Joined: Jan 2025</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.js') }}"></script>
    @yield('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
    });
</script>

</body>
</html>
