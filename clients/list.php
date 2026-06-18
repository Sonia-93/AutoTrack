<?php
$page_title = 'Clients';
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
    $where  = "WHERE full_name LIKE ? OR national_id LIKE ? OR telephone LIKE ?";
    $params = [$like, $like, $like];
    $types  = 'sss';
}

$count_sql = "SELECT COUNT(*) as total FROM clients $where";
$stmt = $conn->prepare($count_sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total_rows  = $stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $per_page);

$data_sql = "SELECT * FROM clients $where ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt2 = $conn->prepare($data_sql);
if ($params) {
    $p2 = array_merge($params, [$per_page, $offset]);
    $t2 = $types . 'ii';
    $stmt2->bind_param($t2, ...$p2);
} else {
    $stmt2->bind_param('ii', $per_page, $offset);
}
$stmt2->execute();
$clients = $stmt2->get_result();
?>

<div class="panel">
    <div class="panel-header">
        <span class="panel-title"><i class="fa-solid fa-users me-2" style="color:var(--green)"></i>Clients — <?= $total_rows ?> total</span>
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" style="width:200px;padding:8px 12px!important;" placeholder="Search clients…" value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-ghost" style="padding:8px 14px;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
            <a href="add.php" class="btn-green" style="padding:9px 18px;font-size:13px;">
                <i class="fa-solid fa-plus"></i> Add
            </a>
        </div>
    </div>

    <?php if ($clients->num_rows > 0): ?>
    <div style="overflow-x:auto;">
        <table class="magerwa-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>National ID</th>
                    <th>Telephone</th>
                    <th>Address</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = $offset + 1; while ($row = $clients->fetch_assoc()): ?>
                <tr>
                    <td><span class="badge-white"><?= $i++ ?></span></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>
                    <td><code style="color:#aaa;font-size:12px;"><?= htmlspecialchars($row['national_id']) ?></code></td>
                    <td><?= htmlspecialchars($row['telephone']) ?></td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($row['address']) ?></td>
                    <td><span class="badge-white"><?= date('d M Y', strtotime($row['created_at'])) ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination-wrap">
        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
            <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>" class="page-btn <?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

    <?php else: ?>
    <div class="empty-state">
        <div class="empty-state-icon"><i class="fa-solid fa-users"></i></div>
        <h5><?= $search ? 'No results found' : 'No Clients Yet' ?></h5>
        <p><?= $search ? 'Try a different search term.' : 'Start by adding a client.' ?></p>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>