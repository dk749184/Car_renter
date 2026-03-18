<?php
require_once 'includes/header.php';
require_once 'config/db.php';

// Fetch total stats for homepage
$db = getDB();

$totalCars     = $db->query("SELECT COUNT(*) as cnt FROM cars WHERE is_available = 1")->fetch_assoc()['cnt'];
$totalAgencies = $db->query("SELECT COUNT(*) as cnt FROM agencies")->fetch_assoc()['cnt'];
$totalBookings = $db->query("SELECT COUNT(*) as cnt FROM bookings")->fetch_assoc()['cnt'];
?>

<!-- Hero Section -->
<div class="hero-section">
    <h1><i class="bi bi-car-front-fill text-warning"></i> CarRental Agency</h1>
    <p>Find & book your perfect car at the best price</p>
    <a href="/car_rental/cars/available.php" class="btn btn-warning btn-lg mt-3">
        <i class="bi bi-search"></i> Browse Available Cars
    </a>
</div>

<!-- Stats Row -->
<div class="row text-center mb-4 g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="fs-1 text-warning fw-bold"><?= $totalCars ?></div>
            <div class="text-muted">Cars Available</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="fs-1 text-warning fw-bold"><?= $totalAgencies ?></div>
            <div class="text-muted">Partner Agencies</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-3 p-3">
            <div class="fs-1 text-warning fw-bold"><?= $totalBookings ?></div>
            <div class="text-muted">Total Bookings</div>
        </div>
    </div>
</div>

<!-- CTA Cards -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
            <h4><i class="bi bi-person-fill text-warning"></i> For Customers</h4>
            <p class="text-muted">
                Register as a customer to browse and book cars from our 
                verified partner agencies at great prices.
            </p>
            <div class="mt-auto d-flex gap-2">
                <a href="/car_rental/customer/register.php" class="btn btn-dark">
                    Register
                </a>
                <a href="/car_rental/customer/login.php" class="btn btn-outline-dark">
                    Login
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-3 p-4 h-100">
            <h4><i class="bi bi-building-fill text-warning"></i> For Agencies</h4>
            <p class="text-muted">
                Register your car rental agency to list your cars and 
                manage bookings from customers easily.
            </p>
            <div class="mt-auto d-flex gap-2">
                <a href="/car_rental/agency/register.php" class="btn btn-dark">
                    Register
                </a>
                <a href="/car_rental/agency/login.php" class="btn btn-outline-dark">
                    Login
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>