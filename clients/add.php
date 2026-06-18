<?php
$page_title = 'Add Client';
require_once '../includes/header.php';
require_once '../config/db.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['full_name'] ?? '');
    $nid   = trim($_POST['national_id'] ?? '');
    $phone = trim($_POST['telephone'] ?? '');
    $addr  = trim($_POST['address'] ?? '');

    if (!$name || !$nid || !$phone || !$addr) {
        $error = 'All fields are required.';
    } else {
        $check = $conn->prepare("SELECT id FROM clients WHERE national_id = ?");
        $check->bind_param("s", $nid);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = 'A client with this National ID already exists.';
        } else {
            $stmt = $conn->prepare("INSERT INTO clients (full_name, national_id, telephone, address) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $nid, $phone, $addr);
            if ($stmt->execute()) {
                $success = "Client \"$name\" registered successfully!";
                $_POST = [];
            } else {
                $error = 'Failed to register client. Please try again.';
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <span class="panel-title"><i class="fa-solid fa-user-plus me-2" style="color:var(--green)"></i>Register New Client</span>
                <a href="list.php" class="btn-ghost" style="padding:7px 16px;font-size:12px;">
                    <i class="fa-solid fa-list"></i> All Clients
                </a>
            </div>
            <div class="panel-body">
                <?php if ($error): ?>
                    <div class="alert-error-dark"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert-success-dark"><i class="fa-solid fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" placeholder="e.g. Uwase Marie Claire" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">National ID</label>
                            <input type="text" name="national_id" class="form-control" placeholder="1XXXXXXXXXXXXXXXXX" value="<?= htmlspecialchars($_POST['national_id'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Telephone</label>
                            <input type="text" name="telephone" class="form-control" placeholder="+250 7XX XXX XXX" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="e.g. KG 14 Ave, Kigali, Rwanda" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-green"><i class="fa-solid fa-save"></i> Save Client</button>
                        <a href="list.php" class="btn-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
