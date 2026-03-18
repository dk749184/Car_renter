<?php
require_once '../includes/header.php';

$error   = $_SESSION['error']   ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>

<div class="auth-card card">
    <div class="card-header">
        <i class="bi bi-box-arrow-in-right"></i> Customer Login
    </div>
    <div class="card-body p-4">

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form action="/car_rental/actions/customer_login.php" method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="john@example.com"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Your password"
                    required
                >
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-dark btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </div>

        </form>

        <p class="text-center mt-3 text-muted">
            Don't have an account? 
            <a href="/car_rental/customer/register.php">Register here</a>
        </p>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>