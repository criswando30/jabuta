<?php
require_once 'config/config.php';
requireLogin();

$page_title = 'Check-in Online';
$error = '';
$booking = null;

// Handle check-in form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reservation_id = (int)$_POST['reservation_id'];
    $room_id = (int)$_POST['room_id'];
    $notes = sanitize($_POST['notes']);
    
    // Verify reservation belongs to user
    $stmt = $conn->prepare("SELECT * FROM reservations WHERE reservation_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $reservation_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Insert check-in record
        $checkin_date = date('Y-m-d H:i:s');
        $stmt2 = $conn->prepare("INSERT INTO checkins (reservation_id, checkin_date, room_id, notes) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("isis", $reservation_id, $checkin_date, $room_id, $notes);
        
        if ($stmt2->execute()) {
            // Update reservation status
            $stmt3 = $conn->prepare("UPDATE reservations SET booking_status = 'checked_in' WHERE reservation_id = ?");
            $stmt3->bind_param("i", $reservation_id);
            $stmt3->execute();
            
            // Update room status
            $stmt4 = $conn->prepare("UPDATE rooms SET status = 'occupied' WHERE room_id = ?");
            $stmt4->bind_param("i", $room_id);
            $stmt4->execute();
            
            logActivity($conn, $_SESSION['user_id'], 'checkin', "Check-in untuk reservation ID: $reservation_id", getClientIP());
            
            $_SESSION['success_message'] = 'Check-in berhasil! Selamat menikmati penginapan Anda.';
            header("Location: profile.php");
            exit();
        } else {
            $error = 'Gagal melakukan check-in. Silakan coba lagi.';
        }
    } else {
        $error = 'Reservasi tidak ditemukan.';
    }
}

// Get booking by code
if (isset($_GET['booking_code'])) {
    $booking_code = sanitize($_GET['booking_code']);
    
    $stmt = $conn->prepare("
        SELECT r.*, h.hotel_name, h.address, rt.type_name, rt.capacity
        FROM reservations r
        JOIN hotels h ON r.hotel_id = h.hotel_id
        JOIN room_types rt ON r.room_type_id = rt.room_type_id
        WHERE r.booking_code = ? AND r.user_id = ?
    ");
    $stmt->bind_param("si", $booking_code, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $booking = $result->fetch_assoc();
        
        // Check if already checked in
        $check_stmt = $conn->prepare("SELECT checkin_id FROM checkins WHERE reservation_id = ?");
        $check_stmt->bind_param("i", $booking['reservation_id']);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = 'Anda sudah melakukan check-in untuk booking ini.';
            $booking = null;
        }
        
        // Get available rooms for this room type
        if ($booking) {
            $rooms_query = "
                SELECT r.* FROM rooms r
                WHERE r.room_type_id = {$booking['room_type_id']} 
                AND r.status = 'available'
                LIMIT 10
            ";
            $rooms_result = $conn->query($rooms_query);
        }
    } else {
        $error = 'Kode booking tidak ditemukan atau bukan milik Anda.';
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header text-white text-center py-4" 
                     style="background: linear-gradient(135deg, var(--gorga-red), #8B1428);">
                    <h3 class="mb-0">
                        <i class="fas fa-check-circle"></i> Check-in Online
                    </h3>
                    <p class="mb-0">Verifikasi data booking dan lakukan check-in</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!$booking): ?>
                        <!-- Search Form -->
                        <div class="text-center mb-4">
                            <i class="fas fa-search fa-3x mb-3" style="color: var(--gorga-gold);"></i>
                            <h5>Masukkan Kode Booking Anda</h5>
                        </div>
                        
                        <form method="GET" action="">
                            <div class="input-group input-group-lg mb-3">
                                <span class="input-group-text">
                                    <i class="fas fa-barcode"></i>
                                </span>
                                <input type="text" class="form-control" name="booking_code" 
                                       placeholder="Contoh: JBT-20241229-ABC123" required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="alert alert-info">
                            <h6 class="mb-2"><i class="fas fa-info-circle"></i> Informasi Check-in:</h6>
                            <ul class="mb-0 small">
                                <li>Check-in dapat dilakukan mulai pukul 14:00</li>
                                <li>Pastikan membawa identitas diri (KTP/SIM/Paspor)</li>
                                <li>Harap tunjukkan kode booking ini saat tiba di hotel</li>
                                <li>Jika ada kendala, hubungi customer service kami</li>
                            </ul>
                        </div>
                        
                    <?php else: ?>
                        <!-- Booking Details -->
                        <div class="alert alert-success mb-4">
                            <h5 class="mb-2">
                                <i class="fas fa-check-circle"></i> Booking Ditemukan!
                            </h5>
                            <p class="mb-0">Silakan verifikasi data booking Anda di bawah ini.</p>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-2">Kode Booking</h6>
                                        <h4 class="mb-0 fw-bold" style="color: var(--gorga-red);">
                                            <?php echo $booking['booking_code']; ?>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light mb-3">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-2">Status Booking</h6>
                                        <h5 class="mb-0">
                                            <span class="badge bg-info">
                                                <?php echo ucfirst($booking['booking_status']); ?>
                                            </span>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-4 border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-hotel"></i> Detail Hotel</h6>
                            </div>
                            <div class="card-body">
                                <h5 class="fw-bold"><?php echo $booking['hotel_name']; ?></h5>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo $booking['address']; ?>
                                </p>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong>Tipe Kamar:</strong><br>
                                            <?php echo $booking['type_name']; ?>
                                        </p>
                                        <p class="mb-2">
                                            <strong>Jumlah Kamar:</strong><br>
                                            <?php echo $booking['num_rooms']; ?> kamar
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong>Tamu:</strong><br>
                                            <?php echo $booking['num_adults']; ?> Dewasa, <?php echo $booking['num_children']; ?> Anak
                                        </p>
                                        <p class="mb-2">
                                            <strong>Total Harga:</strong><br>
                                            <span class="text-primary fw-bold fs-5">
                                                <?php echo formatRupiah($booking['total_price']); ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar-check fa-2x mb-2" style="color: var(--gorga-gold);"></i>
                                        <h6 class="text-muted">Check-in</h6>
                                        <h5 class="fw-bold"><?php echo formatTanggalIndo($booking['check_in_date']); ?></h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-calendar-times fa-2x mb-2" style="color: var(--gorga-gold);"></i>
                                        <h6 class="text-muted">Check-out</h6>
                                        <h5 class="fw-bold"><?php echo formatTanggalIndo($booking['check_out_date']); ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Check-in Form -->
                        <div class="card border-success">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-door-open"></i> Konfirmasi Check-in</h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" name="reservation_id" value="<?php echo $booking['reservation_id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-door-closed"></i> Pilih Nomor Kamar
                                        </label>
                                        <select class="form-select form-select-lg" name="room_id" required>
                                            <option value="">-- Pilih Kamar --</option>
                                            <?php while($room = $rooms_result->fetch_assoc()): ?>
                                                <option value="<?php echo $room['room_id']; ?>">
                                                    Kamar <?php echo $room['room_number']; ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="fas fa-comment"></i> Catatan (opsional)
                                        </label>
                                        <textarea class="form-control" name="notes" rows="3" 
                                                  placeholder="Tambahkan catatan jika ada"></textarea>
                                    </div>
                                    
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> 
                                        <strong>Perhatian:</strong> Pastikan Anda sudah tiba di hotel sebelum melakukan check-in online.
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-check-circle"></i> Konfirmasi Check-in
                                        </button>
                                        <a href="profile.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali ke Profil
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