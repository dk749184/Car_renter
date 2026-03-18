<?php
require_once '../includes/header.php';

$error   = $_SESSION['error']   ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>

<div class="auth-card card" style="max-width: 540px;">
    <div class="card-header">
        <i class="bi bi-building-add"></i> Agency Registration
    </div>
    <div class="card-body p-4">

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form action="/car_rental/actions/agency_register.php" method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">Agency Name</label>
                <input 
                    type="text" 
                    name="agency_name" 
                    class="form-control" 
                    placeholder="XYZ Car Rentals"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="agency@example.com"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number</label>
                <input 
                    type="tel" 
                    name="phone" 
                    class="form-control" 
                    placeholder="9876543210"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Address</label>
                <textarea 
                    name="address" 
                    class="form-control" 
                    rows="2" 
                    placeholder="Agency address"
                    required
                ></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Min. 6 characters"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Confirm Password</label>
                <input 
                    type="password" 
                    name="confirm_password" 
                    class="form-control" 
                    placeholder="Re-enter password"
                    required
                >
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-dark btn-lg">
                    <i class="bi bi-building-check"></i> Register Agency
                </button>
            </div>

        </form>

        <p class="text-center mt-3 text-muted">
            Already registered? 
            <a href="/car_rental/agency/login.php">Login here</a>
        </p>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>