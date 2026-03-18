<?php
session_start();
require_once '../config/db.php';

// Only agency allowed
if (!isset($_SESSION['agency_id'])) {
    $_SESSION['error'] = "Unauthorized access.";
    header("Location: /car_rental/agency/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /car_rental/agency/add_car.php");
    exit;
}

$agencyId      = $_SESSION['agency_id'];
$carId         = (int)($_POST['car_id']          ?? 0);
$vehicleModel  = trim($_POST['vehicle_model']    ?? '');
$vehicleNumber = trim($_POST['vehicle_number']   ?? '');
$seatingCap    = (int)($_POST['seating_capacity'] ?? 0);
$rentPerDay    = (float)($_POST['rent_per_day']   ?? 0);
$isAvailable   = (int)($_POST['is_available']     ?? 1);

// Validation
if (!$carId || empty($vehicleModel) || empty($vehicleNumber) ||
    $seatingCap <= 0 || $rentPerDay <= 0) {
    $_SESSION['error'] = "All fields are required and must be valid.";
    header("Location: /car_rental/agency/edit_car.php?id=$carId");
    exit;
}

$db = getDB();

// Verify car belongs to this agency
$stmt = $db->prepare("SELECT id FROM cars WHERE id = ? AND agency_id = ?");
$stmt->bind_param("ii", $carId, $agencyId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $_SESSION['error'] = "Car not found or permission denied.";
    $stmt->close();
    header("Location: /car_rental/agency/add_car.php");
    exit;
}
$stmt->close();

// Update car
$stmt = $db->prepare("
    UPDATE cars 
    SET vehicle_model   = ?,
        vehicle_number  = ?,
        seating_capacity = ?,
        rent_per_day    = ?,
        is_available    = ?
    WHERE id = ? AND agency_id = ?
");
$stmt->bind_param("ssidiii", 
    $vehicleModel, 
    $vehicleNumber, 
    $seatingCap, 
    $rentPerDay, 
    $isAvailable, 
    $carId, 
    $agencyId
);

if ($stmt->execute()) {
    $_SESSION['success'] = "Car updated successfully!";
} else {
    $_SESSION['error'] = "Failed to update car.";
}
$stmt->close();

header("Location: /car_rental/agency/edit_car.php?id=$carId");
exit;