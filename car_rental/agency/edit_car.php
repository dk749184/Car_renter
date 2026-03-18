<?php
require_once '../includes/header.php';
require_once '../config/db.php';

// Restrict: only agency can access
if (!$isAgencyLoggedIn) {
    $_SESSION['error'] = "Please login as an agency.";
    header("Location: /car_rental/agency/login.php");
    exit;
}

$db       = getDB();
$agencyId = $_SESSION['agency_id'];
$carId    = (int)($_GET['id'] ?? 0);

// Fetch car — ensure it belongs to this agency
$stmt = $db->prepare("
    SELECT * FROM cars 
    WHERE id = ? AND agency_id = ?
");
$stmt->bind_param("ii", $carId, $agencyId);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$car) {
    $_SESSION['error'] = "Car not found or you don't have permission to edit it.";
    header("Location: /car_rental/agency/add_car.php");
    exit;
}

$error   = $_SESSION['error']   ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>

<h2 class="page-title">
    <i class="bi bi-pencil-square"></i> Edit Car
</h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="/car_rental/actions/edit_car.php" method="POST">

            <input type="hidden" name="car_id" value="<?= $car['id'] ?>">

            <div class="mb-3">
                <label class="form-label fw-semibold">Vehicle Model</label>
                <input 
                    type="text" 
                    name="vehicle_model" 
                    class="form-control"
                    value="<?= htmlspecialchars($car['vehicle_model']) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Vehicle Number</label>
                <input 
                    type="text" 
                    name="vehicle_number" 
                    class="form-control"
                    value="<?= htmlspecialchars($car['vehicle_number']) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Seating Capacity</label>
                <input 
                    type="number" 
                    name="seating_capacity" 
                    class="form-control"
                    value="<?= $car['seating_capacity'] ?>"
                    min="1" max="50"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Rent Per Day (₹)</label>
                <input 
                    type="number" 
                    name="rent_per_day" 
                    class="form-control"
                    value="<?= $car['rent_per_day'] ?>"
                    min="1" step="0.01"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Availability</label>
                <select name="is_available" class="form-select">
                    <option value="1" <?= $car['is_available'] ? 'selected' : '' ?>>
                        Available
                    </option>
                    <option value="0" <?= !$car['is_available'] ? 'selected' : '' ?>>
                        Not Available
                    </option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update Car
                </button>
                <a href="/car_rental/agency/add_car.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>