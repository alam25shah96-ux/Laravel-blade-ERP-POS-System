<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>POS Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
     <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }

        .invoice-box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-top: 40px;
        }

        .invoice-header {
            border-bottom: 2px solid #0d6efd;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            color: #0d6efd;
        }

        .table th {
            background-color: #0d6efd;
            color: white;
        }

        .total-section {
            font-size: 18px;
            font-weight: bold;
        }

        .print-btn {
            background: #3a3458;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .print-btn:hover {
            background: #084298;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">🧾 POS Demo</a>
            <div class="d-flex">
                <a href="/" class="btn btn-outline-light me-2">Products</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
