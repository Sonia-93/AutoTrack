<?php
$page_title = 'All Records';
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
    $where  = "WHERE vl.plate_number LIKE ? OR c.full_name LIKE ? OR v.manufacturer LIKE ? OR v.model_name LIKE ?";
    $params = [$like, $like, $like, $like];
    $types  = 'ssss';
}

$count_sql = "SELECT COUNT(*) as total FROM vehicle_links vl
              JOIN clients c ON vl.client_id = c.id
              JOIN vehicles v ON vl.vehicle_id = v.id $where";
$stmt = $conn->prepare($count_sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total_rows  = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $per_page);

$data_sql = "SELECT vl.id, vl.plate_number, vl.linked_at,
                    c.full_name AS client_name, c.telephone, c.national_id AS client_nid,
                    v.manufacturer, v.model_name, v.manufacture_year, v.chassis_number, v.price
             FROM vehicle_links vl
             JOIN clients c ON vl.client_id = c.id
             JOIN vehicles v ON vl.vehicle_id = v.id
             $where
             ORDER BY vl.linked_at DESC
             LIMIT ? OFFSET ?";
$stmt2 = $conn->prepare($data_sql);
if ($params) {
    $p2 = array_merge($params, [$per_page, $offset]);
    $t2 = $types . 'ii';
    $stmt2->bind_param($t2, ...$p2);
} else {
    $stmt2->bind_param('ii', $per_page, $offset);
}
$stmt2->execute();
$records = $stmt2->get_result();
?>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title"><i class="fa-solid fa-table-list me-2" style="color:var(--green)"></i>Vehicle Records — <?= $total_rows ?> total</span>
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" style="width:220px;padding:8px 12px!important;" placeholder="Search records…" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-ghost" style="padding:8px 14px;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
            <a href="link.php" class="btn-green" style="padding:9px 18px;font-size:13px;">
                <i class="fa-solid fa-link"></i> New Link
            </a>
        </div>
    </div>

    <?php if ($records->num_rows > 0): ?>
    <div style="overflow-x:auto;">
        <table class="magerwa-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Plate No.</th>
                    <th>Client</th>
                    <th>Phone</th>
                    <th>Vehicle</th>
                    <th>Chassis</th>
                    <th>Year</th>
                    <th>Price (RWF)</th>
                    <th>Linked On</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = $offset + 1; while ($row = $records->fetch_assoc()): ?>
                <tr>
                    <td><span class="badge-white"><?= $i++ ?></span></td>
                    <td><span class="plate"><?= htmlspecialchars($row['plate_number']) ?></span></td>
                    <td>
                        <div style="font-weight:600;color:var(--white)"><?= htmlspecialchars($row['client_name']) ?></div>
                        <div style="font-size:11px;color:var(--muted)"><?= htmlspecialchars($row['client_nid']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($row['telephone']) ?></td>
                    <td>
                        <div style="font-weight:600;color:var(--white)"><?= htmlspecialchars($row['manufacturer'] . ' ' . $row['model_name']) ?></div>
                    </td>
                    <td><code style="color:#aaa;font-size:11px;"><?= htmlspecialchars($row['chassis_number']) ?></code></td>
                    <td><?= $row['manufacture_year'] ?></td>
                    <td><?= number_format($row['price']) ?></td>
                    <td><span class="badge-green"><?= date('d M Y', strtotime($row['linked_at'])) ?></span></td>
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
        <div class="empty-state-icon"><i class="fa-solid fa-table-list"></i></div>
        <h5><?= $search ? 'No results found' : 'No Records Yet' ?></h5>
        <p><?= $search ? 'Try a different search term.' : 'Link a vehicle to a client to see records here.' ?></p>
        <?php if (!$search): ?>
        <a href="link.php" class="btn-green mt-3"><i class="fa-solid fa-link"></i> Create First Linkage</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>