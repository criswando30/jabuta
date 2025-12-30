<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Log Aktivitas';

// Get all logs
$query = "
    SELECT al.*, u.username, u.full_name
    FROM activity_logs al
    LEFT JOIN users u ON al.user_id = u.user_id
    ORDER BY al.created_at DESC LIMIT 500
";

$logs_result = $conn->query($query);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-history"></i> Log Aktivitas
            </h2>
            <p class="text-muted mb-0">Riwayat aktivitas pengguna dan admin</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($log = $logs_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $log['log_id']; ?></td>
                                <td>
                                    <small>
                                        <?php echo date('d/m/Y H:i:s', strtotime($log['created_at'])); ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($log['username']): ?>
                                        <strong><?php echo $log['username']; ?></strong><br>
                                        <small class="text-muted"><?php echo $log['full_name']; ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">System</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $badge_colors = [
                                        'login' => 'success',
                                        'logout' => 'secondary',
                                        'register' => 'info',
                                        'create' => 'primary',
                                        'update' => 'warning',
                                        'delete' => 'danger',
                                        'process' => 'info'
                                    ];
                                    
                                    $badge_color = 'secondary';
                                    foreach ($badge_colors as $key => $color) {
                                        if (stripos($log['action'], $key) !== false) {
                                            $badge_color = $color;
                                            break;
                                        }
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $badge_color; ?>">
                                        <?php echo str_replace('_', ' ', $log['action']); ?>
                                    </span>
                                </td>
                                <td><?php echo $log['description']; ?></td>
                                <td><code><?php echo $log['ip_address']; ?></code></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
code {
    font-size: 0.85rem;
    color: #6c757d;
}

.table-sm td {
    vertical-align: middle;
}
</style>

<?php include '../includes/footer.php'; ?>