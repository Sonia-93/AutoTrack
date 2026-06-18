<?php
$page_title = 'Link Vehicle';
require_once '../includes/header.php';
require_once '../config/db.php';

$error = $success = '';

// Fetch unlinked vehicles (not already in vehicle_links)
$vehicles_result = $conn->query("
    SELECT v.id, v.chassis_number, v.manufacturer, v.model_name, v.manufacture_year
    FROM vehicles v
    LEFT JOIN vehicle_links vl ON v.id = vl.vehicle_id
    WHERE vl.id IS NULL
    ORDER BY v.manufacturer, v.model_name
");

$clients_result = $conn->query("SELECT id, full_name, national_id FROM clients ORDER BY full_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_id  = (int)($_POST['vehicle_id'] ?? 0);
    $client_id   = (int)($_POST['client_id'] ?? 0);
    $plate       = strtoupper(trim($_POST['plate_number'] ?? ''));

    if (!$vehicle_id || !$client_id || !$plate) {
        $error = 'All fields are required.';
    } elseif (!preg_match('/^[A-Z0-9\s\-]{3,15}$/', $plate)) {
        $error = 'Plate number must be 3–15 alphanumeric characters.';
    } else {
        // Check plate uniqueness
        $chk = $conn->prepare("SELECT id FROM vehicle_links WHERE plate_number = ?");
        $chk->bind_param("s", $plate);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $error = 'This plate number is already assigned to another vehicle.';
        } else {
            $chk2 = $conn->prepare("SELECT id FROM vehicle_links WHERE vehicle_id = ?");
            $chk2->bind_param("i", $vehicle_id);
            $chk2->execute();
            $chk2->store_result();
            if ($chk2->num_rows > 0) {
                $error = 'This vehicle is already linked to a client.';
            } else {
                $stmt = $conn->prepare("INSERT INTO vehicle_links (vehicle_id, client_id, plate_number) VALUES (?, ?, ?)");
                $stmt->bind_param("iis", $vehicle_id, $client_id, $plate);
                if ($stmt->execute()) {
                    $success = "Vehicle successfully linked with plate number <strong>$plate</strong>.";
                    $_POST = [];
                    header("Refresh: 2; url=list.php");
                } else {
                    $error = 'Failed to create link. Please try again.';
                }
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <span class="panel-title"><i class="fa-solid fa-link me-2" style="color:var(--green)"></i>Link Vehicle to Client</span>
                <a href="list.php" class="btn-ghost" style="padding:7px 16px;font-size:12px;">
                    <i class="fa-solid fa-list"></i> All Records
                </a>
            </div>
            <div class="panel-body">
                <?php if ($error): ?>
                    <div class="alert-error-dark"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert-success-dark"><i class="fa-solid fa-check-circle"></i> <?= $success ?> — Redirecting…</div>
                <?php endif; ?>

                <?php if ($vehicles_result->num_rows === 0): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fa-solid fa-car-side"></i></div>
                        <h5>No Unlinked Vehicles</h5>
                        <p>All registered vehicles are already linked to clients, or no vehicles have been added yet.</p>
                        <a href="../vehicles/add.php" class="btn-green mt-3"><i class="fa-solid fa-plus"></i> Add a Vehicle</a>
                    </div>
                <?php else: ?>
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label">Select Vehicle</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">— Choose a vehicle —</option>
                            <?php $vehicles_result->data_seek(0); while ($v = $vehicles_result->fetch_assoc()): ?>
                            <option value="<?= $v['id'] ?>" <?= ($_POST['vehicle_id'] ?? '') == $v['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($v['manufacturer'] . ' ' . $v['model_name'] . ' (' . $v['manufacture_year'] . ') — ' . $v['chassis_number']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Select Client</label>
                        <select name="client_id" class="form-select" required>
                            <option value="">— Choose a client —</option>
                            <?php while ($c = $clients_result->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>" <?= ($_POST['client_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['full_name'] . ' — ' . $c['national_id']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Plate Number</label>
                        <input type="text" name="plate_number" class="form-control" placeholder="e.g. RAB 123 A" value="<?= htmlspecialchars(strtoupper($_POST['plate_number'] ?? '')) ?>" style="text-transform:uppercase;letter-spacing:2px;font-weight:600;" required>
                        <small style="color:var(--muted);font-size:11px;margin-top:6px;display:block;">Must be unique. Letters and numbers only.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-green"><i class="fa-solid fa-link"></i> Create Linkage</button>
                        <a href="list.php" class="btn-ghost">Cancel</a>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>