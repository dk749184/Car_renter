<?php
require_once '../includes/header.php';
require_once '../config/db.php';

$db = getDB();

// Success/error messages
$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error']   ?? '';
unset($_SESSION['success'], $_SESSION['error']);

// Fetch all available cars with agency name
$sql = "
    SELECT 
        c.id,
        c.vehicle_model,
        c.vehicle_number,
        c.seating_capacity,
        c.rent_per_day,
        a.agency_name
    FROM cars c
    JOIN agencies a ON c.agency_id = a.id
    WHERE c.is_available = 1
    ORDER BY c.created_at DESC
";
$result = $db->query($sql);
$cars   = $result->fetch_all(MYSQLI_ASSOC);
?>

<h2 class="page-title">
    <i class="bi bi-car-front"></i> Available Cars
</h2>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($cars)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No cars available for rent at the moment.
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($cars as $car): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card car-card h-100">

                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi bi-car-front-fill"></i>
                            <?= htmlspecialchars($car['vehicle_model']) ?>
                        </span>
                        <span class="badge bg-warning text-dark">
                            ₹<?= number_format($car['rent_per_day'], 2) ?>/day
                        </span>
                    </div>

                    <div class="card-body">
                        <!-- Car Details -->
                        <ul class="list-unstyled mb-3">
                            <li class="mb-1">
                                <i class="bi bi-hash text-warning"></i>
                                <strong>Number:</strong>
                                <?= htmlspecialchars($car['vehicle_number']) ?>
                            </li>
                            <li class="mb-1">
                                <i class="bi bi-people text-warning"></i>
                                <strong>Seats:</strong>
                                <?= $car['seating_capacity'] ?> persons
                            </li>
                            <li class="mb-1">
                                <i class="bi bi-building text-warning"></i>
                                <strong>Agency:</strong>
                                <?= htmlspecialchars($car['agency_name']) ?>
                            </li>
                        </ul>

                        <!-- Booking Form (only for logged-in customers) -->
                        <?php if ($isCustomerLoggedIn): ?>
                            <form 
                                action="/car_rental/actions/rent_car.php" 
                                method="POST"
                            >
                                <input 
                                    type="hidden" 
                                    name="car_id" 
                                    value="<?= $car['id'] ?>"
                                >

                                <div class="mb-2">
                                    <label class="form-label fw-semibold small">
                                        <i class="bi bi-calendar3"></i> Start Date
                                    </label>
                                    <input 
                                        type="date" 
                                        name="start_date" 
                                        class="form-control form-control-sm"
                                        min="<?= date('Y-m-d') ?>"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        <i class="bi bi-clock"></i> Number of Days
                                    </label>
                                    <select 
                                        name="num_days" 
                                        class="form-select form-select-sm"
                                        required
                                    >
                                        <?php for ($d = 1; $d <= 30; $d++): ?>
                                            <option value="<?= $d ?>">
                                                <?= $d ?> Day<?= $d > 1 ? 's' : '' ?>
                                                — ₹<?= number_format($car['rent_per_day'] * $d, 2) ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-warning btn-sm fw-bold">
                                        <i class="bi bi-key-fill"></i> Rent This Car
                                    </button>
                                </div>
                            </form>

                        <?php elseif ($isAgencyLoggedIn): ?>
                            <!-- Agency cannot book -->
                            <div class="alert alert-secondary py-2 small mb-2">
                                <i class="bi bi-info-circle"></i>
                                Agencies cannot rent cars.
                            </div>

                        <?php else: ?>
                            <!-- Guest: show Rent Car button that redirects to login -->
                            <div class="d-grid">
                                <a 
                                    href="/car_rental/customer/login.php" 
                                    class="btn btn-outline-dark btn-sm"
                                >
                                    <i class="bi bi-box-arrow-in-right"></i> Login to Rent
                                </a>
                            </div>
                        <?php endif; ?>

                    </div><!-- end card-body -->
                </div><!-- end car-card -->
            </div>
        <?php endforeach; ?>
    </div><!-- end row -->
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>