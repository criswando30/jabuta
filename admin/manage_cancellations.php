<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Manajemen Pembatalan Reservasi';

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-times-circle"></i> Manajemen Pembatalan Reservasi
            </h2>
            <p class="text-muted mb-0">Kelola pembatalan reservasi dan pengembalian dana</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Pembatalan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php
                                $cancelled_count_result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'cancelled'");
                                echo $cancelled_count_result ? $cancelled_count_result->fetch_assoc()['count'] : 0;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Menunggu Refund
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php
                                $pending_refund_result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'cancelled' AND refund_status = 'pending'");
                                echo $pending_refund_result ? $pending_refund_result->fetch_assoc()['count'] : 0;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Refund Selesai
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php
                                $completed_refund_result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'cancelled' AND refund_status = 'completed'");
                                echo $completed_refund_result ? $completed_refund_result->fetch_assoc()['count'] : 0;
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Refund
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?php
                                $total_refund_result = $conn->query("SELECT SUM(total_price) as total FROM reservations WHERE status = 'cancelled' AND refund_status = 'completed'");
                                $total_refund = $total_refund_result ? $total_refund_result->fetch_assoc()['total'] : 0;
                                echo formatRupiah($total_refund);
                                ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancellations Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list"></i> Daftar Pembatalan Reservasi
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered datatable" id="cancellationsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Hotel</th>
                            <th>Tanggal Check-in</th>
                            <th>Tanggal Pembatalan</th>
                            <th>Total Harga</th>
                            <th>Status Refund</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cancellations_query = "
                            SELECT r.*, u.username, h.hotel_name
                            FROM reservations r
                            JOIN users u ON r.user_id = u.user_id
                            JOIN hotels h ON r.hotel_id = h.hotel_id
                            WHERE r.status = 'cancelled'
                            ORDER BY r.updated_at DESC
                        ";
                        $cancellations_result = $conn->query($cancellations_query);

                        if ($cancellations_result && $cancellations_result->num_rows > 0):
                            while($cancellation = $cancellations_result->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo $cancellation['reservation_id']; ?></td>
                                <td><?php echo sanitize($cancellation['username']); ?></td>
                                <td><?php echo sanitize($cancellation['hotel_name']); ?></td>
                                <td><?php echo formatTanggalIndo($cancellation['check_in_date']); ?></td>
                                <td><?php echo formatTanggalIndo(date('Y-m-d', strtotime($cancellation['updated_at']))); ?></td>
                                <td><?php echo formatRupiah($cancellation['total_price']); ?></td>
                                <td>
                                    <span class="badge bg-<?php
                                        echo $cancellation['refund_status'] == 'completed' ? 'success' :
                                            ($cancellation['refund_status'] == 'pending' ? 'warning' : 'secondary');
                                    ?>">
                                        <?php echo ucfirst($cancellation['refund_status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info"
                                            onclick="viewCancellationDetails(<?php echo $cancellation['reservation_id']; ?>)">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                    <?php if ($cancellation['refund_status'] == 'pending'): ?>
                                        <button type="button" class="btn btn-sm btn-success"
                                                onclick="processRefund(<?php echo $cancellation['reservation_id']; ?>)">
                                            <i class="fas fa-check"></i> Proses Refund
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-times-circle fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada pembatalan reservasi</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Cancellation Details Modal -->
<div class="modal fade" id="cancellationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye"></i> Detail Pembatalan Reservasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="cancellationDetails">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<style>
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }

    .text-primary {
        color: #5a5c69 !important;
    }

    .text-gray-800 {
        color: #5a5c69 !important;
    }

    .card {
        border: none;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }

    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }

    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .table td {
        vertical-align: middle;
    }
</style>

<script>
function viewCancellationDetails(reservationId) {
    // Load cancellation details via AJAX
    fetch(`get_cancellation_details.php?id=${reservationId}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('cancellationDetails').innerHTML = data;
            const modal = new bootstrap.Modal(document.getElementById('cancellationModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error loading cancellation details:', error);
            alert('Gagal memuat detail pembatalan');
        });
}

function processRefund(reservationId) {
    if (confirm('Apakah Anda yakin ingin memproses refund untuk reservasi ini?')) {
        // Process refund via AJAX
        fetch(`process_refund.php?id=${reservationId}`, {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Refund berhasil diproses');
                location.reload();
            } else {
                alert('Gagal memproses refund: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error processing refund:', error);
            alert('Terjadi kesalahan saat memproses refund');
        });
    }
}
</script>

<?php include '../includes/footer.php'; ?>
