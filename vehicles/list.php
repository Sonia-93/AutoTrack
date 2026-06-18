<?php
$page_title = 'Vehicles';
require_once '../includes/header.php';
require_once '../config/db.php';

$per_page = 8;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $per_page;
$search   = trim($_GET['search'] ?? '');

$where = '';
$params = [];
$types  = '';

if ($search) {
    $like   = "%$search%";
    $where  = "WHERE chassis_number LIKE ? OR manufacturer LIKE ? OR model_name LIKE ?";
    $params = [$like, $like, $like];
    $types  = 'sss';
}

$count_sql = "SELECT COUNT(*) as total FROM vehicles $where";
$stmt = $conn->prepare($count_sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total_rows  = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $per_page);

$data_sql = "SELECT v.*, vl.plate_number FROM vehicles v LEFT JOIN vehicle_links vl ON v.id = vl.vehicle_id $where ORDER BY v.created_at DESC LIMIT ? OFFSET ?";
$stmt2 = $conn->prepare($data_sql);
if ($params) {
    $p2 = array_merge($params, [$per_page, $offset]);
    $t2 = $types . 'ii';
    $stmt2->bind_param($t2, ...$p2);
} else {
    $stmt2->bind_param('ii', $per_page, $offset);
}
$stmt2->execute();
$vehicles = $stmt2->get_result();
?>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title"><i class="fa-solid fa-car me-2" style="color:var(--green)"></i>Vehicles — <?= $total_rows ?> total</span>
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" style="width:200px;padding:8px 12px!important;" placeholder="Search vehicles…" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-ghost" style="padding:8px 14px;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
            <a href="add.php" class="btn-green" style="padding:9px 18px;font-size:13px;">
                <i class="fa-solid fa-plus"></i> Add
            </a>
        </div>
    </div>

    <?php if ($vehicles->num_rows > 0): ?>
    <div style="overflow-x:auto;">
        <table class="magerwa-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Manufacturer</th>
                    <th>Model</th>
                    <th>Chassis No.</th>
                    <th>Year</th>
                    <th>Price (RWF)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = $offset + 1; while ($row = $vehicles->fetch_assoc()): ?>
                <tr>
                    <td><span class="badge-white"><?= $i++ ?></span></td>
                    <td><?= htmlspecialchars($row['manufacturer']) ?></td>
                    <td><?= htmlspecialchars($row['model_name']) ?></td>
                    <td><code style="color:#aaa;font-size:12px;"><?= htmlspecialchars($row['chassis_number']) ?></code></td>
                    <td><?= $row['manufacture_year'] ?></td>
                    <td><?= number_format($row['price']) ?></td>
                    <td>
                        <?php if ($row['plate_number']): ?>
                            <span class="plate"><?= htmlspecialchars($row['plate_number']) ?></span>
                        <?php else: ?>
                            <span class="badge-white" style="color:#888;">Unlinked</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <div class="pagination-wrap">
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
            <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-car"></i></div>
        <h5><?= $search ? 'No results found' : 'No Vehicles Yet' ?></h5>
        <p><?= $search ? 'Try a different search term.' : 'Add your first vehicle to get started.' ?></p>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>