<?php
require_once 'config/config.php';
requireLogin();

$page_title = 'Pengajuan Pembatalan';
$error = '';
$reservation = null;

// Handle cancellation submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reservation_id = (int)$_POST['reservation_id'];
    $reason = sanitize($_POST['reason']);
    
    // Verify reservation belongs to user
    $stmt = $conn->prepare("SELECT * FROM reservations WHERE reservation_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $reservation_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $res = $result->fetch_assoc();
        
        // Check if already cancelled
        if ($res['booking_status'] == 'cancelled') {
            $error = 'Reservasi ini sudah dibatalkan.';
        } else {
            // Check if cancellation already exists
            $check_stmt = $conn->prepare("SELECT cancellation_id FROM cancellations WHERE reservation_id = ?");
            $check_stmt->bind_param("i", $reservation_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $error = 'Anda sudah mengajukan pembatalan untuk reservasi ini.';
            } else {
                // Insert cancellation request
                $stmt2 = $conn->prepare("INSERT INTO cancellations (reservation_id, user_id, reason, cancellation_status) VALUES (?, ?, ?, 'pending')");
                $stmt2->bind_param("iis", $reservation_id, $_SESSION['user_id'], $reason);
                
                if ($stmt2->execute()) {
                    logActivity($conn, $_SESSION['user_id'], 'request_cancellation', "Mengajukan pembatalan untuk reservation ID: $reservation_id", getClientIP());
                    
                    $_SESSION['success_message'] = 'Pengajuan pembatalan berhasil dikirim. Kami akan memprosesnya dalam 1x24 jam.';
                    header("Location: profile.php#cancellations");
                    exit();
                } else {
                    $error = 'Gagal mengajukan pembatalan. Silakan coba lagi.';
                }
            }
        }
    } else {
        $error = 'Reservasi tidak ditemukan.';
    }
}

// Get reservation details
if (isset($_GET['reservation_id'])) {
    $reservation_id = (int)$_GET['reservation_id'];
    
    $stmt = $conn->prepare("
        SELECT r.*, h.hotel_name, rt.type_name
        FROM reservations r
        JOIN hotels h ON r.hotel_id = h.hotel_id
        JOIN room_types rt ON r.room_type_id = rt.room_type_id
        WHERE r.reservation_id = ? AND r.user_id = ?
    ");
    $stmt->bind_param("ii", $reservation_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $reservation = $result->fetch_assoc();
        
        // Check if can be cancelled
        if ($reservation['booking_status'] == 'cancelled') {
            $error = 'Reservasi ini sudah dibatalkan.';
            $reservation = null;
        } elseif ($reservation['booking_status'] == 'checked_in' || $reservation['booking_status'] == 'checked_out') {
            $error = 'Reservasi yang sudah check-in tidak dapat dibatalkan.';
            $reservation = null;
        }
    } else {
        $error = 'Reservasi tidak ditemukan.';
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center py-4" 
                     style="background: linear-gradient(135deg, #dc3545, #c82333);">
                    <h3 class="mb-0">
                        <i class="fas fa-ban"></i> Pengajuan Pembatalan
                    </h3>
                    <p class="mb-0">Ajukan pembatalan reservasi Anda</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                        <div class="text-center">
                            <a href="profile.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Profil
                            </a>
                        </div>
                    <?php elseif (!$reservation): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                            <h5>Reservasi Tidak Ditemukan</h5>
                            <p class="text-muted">Silakan pilih reservasi dari halaman profil Anda.</p>
                            <a href="profile.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Ke Halaman Profil
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Reservation Details -->
                        <div class="alert alert-info mb-4">
                            <h6 class="mb-2">
                                <i class="fas fa-info-circle"></i> Detail Reservasi yang Akan Dibatalkan
                            </h6>
                        </div>
                        
                        <div class="card mb-4 border-primary">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted small">Kode Booking</label>
                                        <h5 class="fw-bold" style="color: var(--gorga-red);">
                                            <?php echo $reservation['booking_code']; ?>
                                        </h5>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-muted small">Status</label>
                                        <h5>
                                            <span class="badge bg-info">
                                                <?php echo ucfirst($reservation['booking_status']); ?>
                                            </span>
                                        </h5>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <strong>Hotel:</strong><br>
                                        <?php echo $reservation['hotel_name']; ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Tipe Kamar:</strong><br>
                                        <?php echo $reservation['type_name']; ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Check-in:</strong><br>
                                        <?php echo formatTanggalIndo($reservation['check_in_date']); ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Check-out:</strong><br>
                                        <?php echo formatTanggalIndo($reservation['check_out_date']); ?>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Jumlah Kamar:</strong><br>
                                        <?php echo $reservation['num_rooms']; ?> kamar
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <strong>Total Harga:</strong><br>
                                        <span class="text-primary fw-bold fs-5">
                                            <?php echo formatRupiah($reservation['total_price']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cancellation Policy -->
                        <div class="card mb-4 border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0">
                                    <i class="fas fa-file-contract"></i> Kebijakan Pembatalan
                                </h6>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li>Pembatalan lebih dari 7 hari sebelum check-in: Refund 100%</li>
                                    <li>Pembatalan 3-7 hari sebelum check-in: Refund 50%</li>
                                    <li>Pembatalan kurang dari 3 hari sebelum check-in: Tidak ada refund</li>
                                    <li>Proses refund memakan waktu 7-14 hari kerja</li>
                                    <li>Pembatalan akan diproses maksimal 1x24 jam</li>
                                </ul>
                            </div>
                        </div>
                        
                        <?php
                        // Calculate days until check-in
                        $days_until_checkin = (strtotime($reservation['check_in_date']) - time()) / (60 * 60 * 24);
                        $refund_percentage = 0;
                        
                        if ($days_until_checkin > 7) {
                            $refund_percentage = 100;
                        } elseif ($days_until_checkin >= 3) {
                            $refund_percentage = 50;
                        }
                        
                        $refund_amount = ($reservation['total_price'] * $refund_percentage) / 100;
                        ?>
                        
                        <div class="alert alert-success mb-4">
                            <h6 class="mb-2">
                                <i class="fas fa-calculator"></i> Estimasi Pengembalian Dana
                            </h6>
                            <p class="mb-0">
                                Berdasarkan waktu pembatalan, Anda akan menerima refund sebesar 
                                <strong><?php echo $refund_percentage; ?>%</strong> = 
                                <strong class="text-success fs-5">
                                    <?php echo formatRupiah($refund_amount); ?>
                                </strong>
                            </p>
                        </div>
                        
                        <!-- Cancellation Form -->
                        <div class="card border-danger">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-comment-dots"></i> Form Pembatalan
                                </h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" name="reservation_id" value="<?php echo $reservation['reservation_id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-exclamation-circle"></i> Alasan Pembatalan *
                                        </label>
                                        <textarea class="form-control" name="reason" rows="5" required 
                                                  placeholder="Mohon jelaskan alasan Anda membatalkan reservasi ini..."></textarea>
                                        <small class="text-muted">
                                            Alasan pembatalan akan membantu kami meningkatkan layanan.
                                        </small>
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="agree" required>
                                        <label class="form-check-label" for="agree">
                                            Saya memahami kebijakan pembatalan dan menyetujui untuk membatalkan reservasi ini
                                        </label>
                                    </div>
                                    
                                    <div class="alert alert-danger">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan. Pastikan Anda benar-benar ingin membatalkan reservasi.
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-danger btn-lg">
                                            <i class="fas fa-ban"></i> Ajukan Pembatalan
                                        </button>
                                        <a href="profile.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>