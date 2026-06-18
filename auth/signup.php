<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: /majerwa/dashboard.php');
    exit;
}
require_once '../config/db.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $nid       = trim($_POST['national_id'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$phone || !$nid || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check duplicate
        $stmt = $conn->prepare("SELECT id FROM admins WHERE email = ? OR national_id = ?");
        $stmt->bind_param("ss", $email, $nid);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'An admin with this email or National ID already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO admins (full_name, email, phone, national_id, password) VALUES (?, ?, ?, ?, ?)");
            $ins->bind_param("sssss", $name, $email, $phone, $nid, $hashed);
            if ($ins->execute()) {
                $success = 'Account created! You can now log in.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magerwa | Admin Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="/majerwa/assets/style.css" rel="stylesheet">
</head>
<body class="auth-body">
<div class="auth-card">
    <div class="auth-card-header">
        <div class="auth-logo"><i class="fa-solid fa-warehouse"></i></div>
        <div class="auth-title">Create Admin Account</div>
        <div class="auth-subtitle">Magerwa Bonded Warehouse System</div>
    </div>
    <div class="auth-card-body">
        <?php if ($error): ?>
            <div class="alert-error-dark"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert-success-dark"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="e.g. Jean Paul Habimana" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@magerwa.rw" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="+250 7XX XXX XXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">National ID</label>
                    <input type="text" name="national_id" class="form-control" placeholder="1XXXXXXXXXXXXXXXXX" value="<?= htmlspecialchars($_POST['national_id'] ?? '') ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>
            <button type="submit" class="btn-green w-100" style="justify-content:center;">
                <i class="fa-solid fa-user-shield"></i> Create Account
            </button>
        </form>

        <div class="auth-footer-link">
            Already have an account? <a href="login.php">Sign in</a>
        </div>
    </div>
</div>
</body>
</html>