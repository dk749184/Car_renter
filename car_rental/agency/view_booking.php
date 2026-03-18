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

// Fetch all bookings for this agency's cars
$sql = "
    SELECT 
        b.id             AS booking_id,
        c.vehicle_model,
        c.vehicle_number,
        cu.full_name     AS customer_name,
        cu.email         AS customer_email,
        cu.phone         AS customer_phone,
        b.start_date,
        b.num_days,
        b.total_amount,
        b.booked_at
    FROM bookings b
    JOIN cars     c  ON b.car_id      = c.id
    JOIN customers cu ON b.customer_id = cu.id
    WHERE c.agency_id = ?
    ORDER BY b.booked_at DESC
";
$stmt = $db->prepare($sql);
$stmt->bind_param("i", $agencyId);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<h2 class="page-title">
    <i class="bi bi-journal-check"></i> View Booked Cars
</h2>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No bookings found for your cars yet.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm rounded-3 overflow-hidden">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Car Model</th>
                    <th>Vehicle No.</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Start Date</th>
                    <th>Days</th>
                    <th>Total (₹)</th>
                    <th>Booked On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $i => $b): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($b['vehicle_model']) ?></td>
                        <td><?= htmlspecialchars($b['vehicle_number']) ?></td>
                        <td><?= htmlspecialchars($b['customer_name']) ?></td>
                        <td><?= htmlspecialchars($b['customer_email']) ?></td>
                        <td><?= htmlspecialchars($b['customer_phone']) ?></td>
                        <td><?= date('d M Y', strtotime($b['start_date'])) ?></td>
                        <td><?= $b['num_days'] ?></td>
                        <td>₹<?= number_format($b['total_amount'], 2) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($b['booked_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>