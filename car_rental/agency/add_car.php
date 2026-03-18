<?php
require_once '../includes/header.php';
require_once '../config/db.php';

// Restrict: only agency can access
if (!$isAgencyLoggedIn) {
    $_SESSION['error'] = "Please login as an agency to access this page.";
    header("Location: /car_rental/agency/login.php");
    exit;
}

$error   = $_SESSION['error']   ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);

// Fetch cars added by this agency
$db        = getDB();
$agencyId  = $_SESSION['agency_id'];
$stmt      = $db->prepare("
    SELECT * FROM cars 
    WHERE agency_id = ? 
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $agencyId);
$stmt->execute();
$myCars = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<h2 class="page-title">
    <i class="bi bi-plus-circle"></i> Add New Car
</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<!-- Add Car Form -->
<div class="card border-0 shadow-sm rounded-3 mb-5">
    <div class="card-body p-4">
        <form action="/car_rental/actions/add_car.php" method="POST">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vehicle Model</label>
                    <input 
                        type="text" 
                        name="vehicle_model" 
                        class="form-control" 
                        placeholder="e.g. Toyota Innova"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Vehicle Number</label>
                    <input 
                        type="text" 
                        name="vehicle_number" 
                        class="form-control" 
                        placeholder="e.g. MH12AB1234"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Seating Capacity</label>
                    <input 
                        type="number" 
                        name="seating_capacity" 
                        class="form-control" 
                        placeholder="e.g. 5"
                        min="1" 
                        max="50"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Rent Per Day (₹)</label>
                    <input 
                        type="number" 
                        name="rent_per_day" 
                        class="form-control" 
                        placeholder="e.g. 1500"
                        min="1"
                        step="0.01"
                        required
                    >
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-plus-lg"></i> Add Car
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- My Cars Table -->
<h4 class="page-title">
    <i class="bi bi-list-ul"></i> My Listed Cars
</h4>

<?php if (empty($myCars)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> You haven't added any cars yet.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Model</th>
                    <th>Number</th>
                    <th>Seats</th>
                    <th>Rent/Day</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myCars as $index => $car): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($car['vehicle_model']) ?></td>
                        <td><?= htmlspecialchars($car['vehicle_number']) ?></td>
                        <td><?= $car['seating_capacity'] ?></td>
                        <td>₹<?= number_format($car['rent_per_day'], 2) ?></td>
                        <td>
                            <?php if ($car['is_available']): ?>
                                <span class="badge bg-success">Available</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Booked</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a 
                                href="/car_rental/agency/edit_car.php?id=<?= $car['id'] ?>"
                                class="btn btn-warning btn-sm"
                            >
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>