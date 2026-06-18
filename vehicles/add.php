<?php
$page_title = 'Add Vehicle';
require_once '../includes/header.php';
require_once '../config/db.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chassis = trim($_POST['chassis_number'] ?? '');
    $mfg     = trim($_POST['manufacturer'] ?? '');
    $year    = (int)($_POST['manufacture_year'] ?? 0);
    $price   = trim($_POST['price'] ?? '');
    $model   = trim($_POST['model_name'] ?? '');

    if (!$chassis || !$mfg || !$year || !$price || !$model) {
        $error = 'All fields are required.';
    } elseif ($year < 1900 || $year > (int)date('Y') + 1) {
        $error = 'Enter a valid manufacture year.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Enter a valid price.';
    } else {
        $check = $conn->prepare("SELECT id FROM vehicles WHERE chassis_number = ?");
        $check->bind_param("s", $chassis);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = 'A vehicle with this chassis number already exists.';
        } else {
            $stmt = $conn->prepare("INSERT INTO vehicles (chassis_number, manufacturer, manufacture_year, price, model_name) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssids", $chassis, $mfg, $year, $price, $model);
            if ($stmt->execute()) {
                $success = "Vehicle \"$mfg $model\" added successfully!";
                $_POST = [];
            } else {
                $error = 'Failed to save vehicle. Please try again.';
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <span class="panel-title"><i class="fa-solid fa-car me-2" style="color:var(--green)"></i>Add New Vehicle</span>
                <a href="list.php" class="btn-ghost" style="padding:7px 16px;font-size:12px;">
                    <i class="fa-solid fa-list"></i> All Vehicles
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
                        <label class="form-label">Chassis Number (VIN)</label>
                        <input type="text" name="chassis_number" class="form-control" placeholder="e.g. JN1BANT15U0000001" value="<?= htmlspecialchars($_POST['chassis_number'] ?? '') ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Manufacturer / Company</label>
                            <input type="text" name="manufacturer" class="form-control" placeholder="e.g. Toyota" value="<?= htmlspecialchars($_POST['manufacturer'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Model Name</label>
                            <input type="text" name="model_name" class="form-control" placeholder="e.g. Land Cruiser V8" value="<?= htmlspecialchars($_POST['model_name'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Manufacture Year</label>
                            <input type="number" name="manufacture_year" class="form-control" placeholder="e.g. 2022" min="1900" max="<?= date('Y') + 1 ?>" value="<?= htmlspecialchars($_POST['manufacture_year'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Price (RWF)</label>
                            <input type="number" name="price" class="form-control" placeholder="e.g. 25000000" min="0" step="0.01" value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-green"><i class="fa-solid fa-save"></i> Save Vehicle</button>
                        <a href="list.php" class="btn-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>