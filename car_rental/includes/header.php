<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Determine active user type
$isCustomerLoggedIn = isset($_SESSION['customer_id']);
$isAgencyLoggedIn   = isset($_SESSION['agency_id']);
$currentPage        = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Agency</title>
    <!-- Bootstrap 5 -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >
    <!-- Bootstrap Icons -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" 
        rel="stylesheet"
    >
    <!-- Custom CSS -->
    <link href="/car_rental/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/car_rental/index.php">
            <i class="bi bi-car-front-fill text-warning"></i> CarRental
        </a>

        <button 
            class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navMenu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">

                <!-- Available Cars - visible to all -->
                <li class="nav-item">
                    <a 
                        class="nav-link <?= $currentPage === 'available.php' ? 'active' : '' ?>" 
                        href="/car_rental/cars/available.php"
                    >
                        <i class="bi bi-car-front"></i> Available Cars
                    </a>
                </li>

                <?php if ($isCustomerLoggedIn): ?>
                    <!-- Customer is logged in -->
                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="bi bi-person-circle"></i> 
                            <?= htmlspecialchars($_SESSION['customer_name']) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="/car_rental/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>

                <?php elseif ($isAgencyLoggedIn): ?>
                    <!-- Agency is logged in -->
                    <li class="nav-item">
                        <a 
                            class="nav-link <?= $currentPage === 'add_car.php' ? 'active' : '' ?>"
                            href="/car_rental/agency/add_car.php"
                        >
                            <i class="bi bi-plus-circle"></i> Add Car
                        </a>
                    </li>
                    <li class="nav-item">
                        <a 
                            class="nav-link <?= $currentPage === 'view_bookings.php' ? 'active' : '' ?>"
                            href="/car_rental/agency/view_bookings.php"
                        >
                            <i class="bi bi-journal-text"></i> View Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="bi bi-building"></i>
                            <?= htmlspecialchars($_SESSION['agency_name']) ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="/car_rental/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>

                <?php else: ?>
                    <!-- Guest User -->
                    <li class="nav-item dropdown">
                        <a 
                            class="nav-link dropdown-toggle" 
                            href="#" 
                            data-bs-toggle="dropdown"
                        >
                            <i class="bi bi-person-plus"></i> Register
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="/car_rental/customer/register.php">
                                    <i class="bi bi-person"></i> As Customer
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/car_rental/agency/register.php">
                                    <i class="bi bi-building"></i> As Agency
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a 
                            class="nav-link dropdown-toggle" 
                            href="#" 
                            data-bs-toggle="dropdown"
                        >
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="/car_rental/customer/login.php">
                                    <i class="bi bi-person"></i> Customer Login
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/car_rental/agency/login.php">
                                    <i class="bi bi-building"></i> Agency Login
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
<!-- End Navbar -->

<main class="py-4">
<div class="container">