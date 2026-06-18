<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';
require_once 'config/db.php';

// Fetch counts
$total_clients  = $conn->query("SELECT COUNT(*) as c FROM clients")->fetch_assoc()['c'];
$total_vehicles = $conn->query("SELECT COUNT(*) as c FROM vehicles")->fetch_assoc()['c'];
$total_linked   = $conn->query("SELECT COUNT(*) as c FROM vehicle_links")->fetch_assoc()['c'];
$unlinked       = $total_vehicles - $total_linked;

// Recent links
$recent = $conn->query("
    SELECT vl.plate_number, vl.linked_at,
           c.full_name AS client_name,
           v.model_name, v.manufacturer
    FROM vehicle_links vl
    JOIN clients c ON vl.client_id = c.id
    JOIN vehicles v ON vl.vehicle_id = v.id
    ORDER BY vl.linked_at DESC
    LIMIT 6
");
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div class="stat-value"><?= $total_clients ?></div>
            <div class="stat-label">TOTAL CLIENTS</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-car"></i></div>
            <div class="stat-value"><?= $total_vehicles ?></div>
            <div class="stat-label">VEHICLES</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-link"></i></div>
            <div class="stat-value"><?= $total_linked ?></div>
            <div class="stat-label">LINKED</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-circle-question"></i></div>
            <div class="stat-value"><?= $unlinked < 0 ? 0 : $unlinked ?></div>
            <div class="stat-label">UNLINKED</div>
        </div>
    </div>
</div>

<!-- Quick Actions + Recent Activity -->
<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel h-100">
            <div class="panel-header">
                <span class="panel-title">Quick Actions</span>
            </div>
            <div class="panel-body d-flex flex-column gap-2">
                <a href="/majerwa/clients/add.php" class="btn-green">
                    <i class="fa-solid fa-user-plus"></i> Register Client
                </a>
                <a href="/majerwa/vehicles/add.php" class="btn-outline-g">
                    <i class="fa-solid fa-circle-plus"></i> Add Vehicle
                </a>
                <a href="/majerwa/linkage/link.php" class="btn-ghost">
                    <i class="fa-solid fa-link"></i> Link Vehicle to Client
                </a>
                <a href="/majerwa/linkage/list.php" class="btn-ghost">
                    <i class="fa-solid fa-table-list"></i> View All Records
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <span class="panel-title">Recent Linkages</span>
                <a href="/majerwa/linkage/list.php" class="btn-ghost" style="padding:7px 14px;font-size:12px;">View All</a>
            </div>
            <?php if ($recent->num_rows > 0): ?>
            <div style="overflow-x:auto;">
                <table class="magerwa-table">
                    <thead>
                        <tr>
                            <th>Plate No.</th>
                            <th>Client</th>
                            <th>Vehicle</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent->fetch_assoc()): ?>
                        <tr>
                            <td><span class="plate"><?= htmlspecialchars($row['plate_number']) ?></span></td>
                            <td><?= htmlspecialchars($row['client_name']) ?></td>
                            <td><?= htmlspecialchars($row['manufacturer'] . ' ' . $row['model_name']) ?></td>
                            <td><span class="badge-white"><?= date('d M Y', strtotime($row['linked_at'])) ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon"><i class="fa-solid fa-link"></i></div>
                <h5>No Linkages Yet</h5>
                <p>Link a vehicle to a client to see records here.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>