<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold fs-4" href="#">HOTEL BOOKIE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav" style="gap: 80px;">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Home</a>
                    </li>
                    <!-- Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Book</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Suite</a></li>
                            <li><a class="dropdown-item" href="#">Solo</a></li>
                            <li><a class="dropdown-item" href="#">Duo</a></li>
                            <li><a class="dropdown-item" href="#">Family</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Add</a>
                    </li>
                </ul>
            </div>

            <div class="d-flex">
                <a href="#" class="btn btn-primary">Button</a>
            </div>
        </div>
    </nav>

    <!-- Cards Section -->
    <div class="container my-5">
        <div class="row justify-content-center g-4">

            <!-- Suite -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card shadow-sm">
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" class="card-img-top" alt="Suite">
                    <div class="card-body">
                        <h5 class="card-title">Suite (TOP SELLER)</h5>
                        <p class="card-text">A card component with a figure, body, title, and action buttons.</p>
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-outline-primary btn-sm">Edit</button>
                            <button class="btn btn-primary btn-sm">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Solo -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card shadow-sm">
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" class="card-img-top" alt="Solo">
                    <div class="card-body">
                        <h5 class="card-title">Solo</h5>
                        <p class="card-text">A card component with a figure, body, title, and action buttons.</p>
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-outline-primary btn-sm">Edit</button>
                            <button class="btn btn-danger btn-sm">Delete</button>
                            <button class="btn btn-primary btn-sm">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duo -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card shadow-sm">
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" class="card-img-top" alt="Duo">
                    <div class="card-body">
                        <h5 class="card-title">Duo</h5>
                        <p class="card-text">A card component with a figure, body, title, and action buttons.</p>
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-outline-primary btn-sm">Edit</button>
                            <button class="btn btn-primary btn-sm">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Family -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card shadow-sm">
                    <img src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" class="card-img-top" alt="Family">
                    <div class="card-body">
                        <h5 class="card-title">Family</h5>
                        <p class="card-text">A card component with a figure, body, title, and action buttons.</p>
                        <div class="d-flex justify-content-end gap-2">
                            <button class="btn btn-outline-primary btn-sm">Edit</button>
                            <button class="btn btn-primary btn-sm">Book Now</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS (for dropdown and navbar toggler) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
