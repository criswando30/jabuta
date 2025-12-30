<?php
require_once 'config/config.php';
requireLogin();

$page_title = 'Profil Saya';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ? WHERE user_id = ?");
    $stmt->bind_param("ssi", $full_name, $phone, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $_SESSION['full_name'] = $full_name;
        $_SESSION['success_message'] = 'Profil berhasil diperbarui';
        logActivity($conn, $_SESSION['user_id'], 'update_profile', 'Update profil pengguna', getClientIP());
    } else {
        $_SESSION['error_message'] = 'Gagal memperbarui profil';
    }
    $stmt->close();
    
    header("Location: profile.php");
    exit();
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current password from database
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 6) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
                $stmt->bind_param("si", $hashed, $_SESSION['user_id']);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = 'Password berhasil diubah';
                    logActivity($conn, $_SESSION['user_id'], 'change_password', 'Mengubah password', getClientIP());
                } else {
                    $_SESSION['error_message'] = 'Gagal mengubah password';
                }
            } else {
                $_SESSION['error_message'] = 'Password minimal 6 karakter';
            }
        } else {
            $_SESSION['error_message'] = 'Konfirmasi password tidak cocok';
        }
    } else {
        $_SESSION['error_message'] = 'Password saat ini salah';
    }
    $stmt->close();
    
    header("Location: profile.php");
    exit();
}

// Get user data
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get user reservations
$reservations_query = "
    SELECT r.*, h.hotel_name, rt.type_name, rt.price_per_night 
    FROM reservations r
    JOIN hotels h ON r.hotel_id = h.hotel_id
    JOIN room_types rt ON r.room_type_id = rt.room_type_id
    WHERE r.user_id = {$_SESSION['user_id']}
    ORDER BY r.created_at DESC
";
$reservations_result = $conn->query($reservations_query);

// Get cancellation requests
$cancellations_query = "
    SELECT c.*, r.booking_code, h.hotel_name 
    FROM cancellations c
    JOIN reservations r ON c.reservation_id = r.reservation_id
    JOIN hotels h ON r.hotel_id = h.hotel_id
    WHERE c.user_id = {$_SESSION['user_id']}
    ORDER BY c.requested_at DESC
";
$cancellations_result = $conn->query($cancellations_query);

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-user-circle fa-5x" style="color: var(--gorga-gold);"></i>
                    </div>
                    <h5 class="fw-bold"><?php echo $user['full_name']; ?></h5>
                    <p class="text-muted small mb-0"><?php echo $user['email']; ?></p>
                    <span class="badge bg-primary mt-2"><?php echo ucfirst($user['user_level']); ?></span>
                </div>
            </div>
            
            <div class="list-group mt-3">
                <a href="#reservations" class="list-group-item list-group-item-action active">
                    <i class="fas fa-calendar-check"></i> Riwayat Reservasi
                </a>
                <a href="#profile" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-edit"></i> Edit Profil
                </a>
                <a href="#password" class="list-group-item list-group-item-action">
                    <i class="fas fa-key"></i> Ubah Password
                </a>
                <a href="#cancellations" class="list-group-item list-group-item-action">
                    <i class="fas fa-ban"></i> Status Pembatalan
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9">
            <!-- Reservations Section -->
            <div id="reservations" class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Riwayat Reservasi</h5>
                </div>
                <div class="card-body">
                    <?php if ($reservations_result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover datatable">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Hotel</th>
                                        <th>Tipe Kamar</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($res = $reservations_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $res['booking_code']; ?></strong></td>
                                            <td><?php echo $res['hotel_name']; ?></td>
                                            <td><?php echo $res['type_name']; ?></td>
                                            <td><?php echo formatTanggalIndo($res['check_in_date']); ?></td>
                                            <td><?php echo formatTanggalIndo($res['check_out_date']); ?></td>
                                            <td>
                                                <?php
                                                $status_badge = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'info',
                                                    'checked_in' => 'primary',
                                                    'checked_out' => 'secondary',
                                                    'cancelled' => 'danger'
                                                ];
                                                ?>
                                                <span class="badge bg-<?php echo $status_badge[$res['booking_status']]; ?>">
                                                    <?php echo ucfirst($res['booking_status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo formatRupiah($res['total_price']); ?></td>
                                            <td>
                                                <?php if ($res['booking_status'] == 'pending' || $res['booking_status'] == 'confirmed'): ?>
                                                    <a href="checkin.php?booking_code=<?php echo $res['booking_code']; ?>" 
                                                       class="btn btn-sm btn-primary" title="Check-in">
                                                        <i class="fas fa-check-circle"></i>
                                                    </a>
                                                    <a href="cancellation.php?reservation_id=<?php echo $res['reservation_id']; ?>" 
                                                       class="btn btn-sm btn-danger" title="Ajukan Pembatalan">
                                                        <i class="fas fa-times-circle"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3"></i>
                            <p>Belum ada riwayat reservasi</p>
                            <a href="reservasi.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Buat Reservasi Baru
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Edit Profile Section -->
            <div id="profile" class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-edit"></i> Edit Profil</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" value="<?php echo $user['username']; ?>" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="full_name" value="<?php echo $user['full_name']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" class="form-control" name="phone" value="<?php echo $user['phone']; ?>">
                            </div>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password Section -->
            <div id="password" class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-key"></i> Ubah Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" name="new_password" required>
                            <small class="text-muted">Minimal 6 karakter</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-primary">
                            <i class="fas fa-key"></i> Ubah Password
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Cancellation Status Section -->
            <div id="cancellations" class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-ban"></i> Status Pembatalan</h5>
                </div>
                <div class="card-body">
                    <?php if ($cancellations_result->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Hotel</th>
                                        <th>Tanggal Ajuan</th>
                                        <th>Status</th>
                                        <th>Refund</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($cancel = $cancellations_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $cancel['booking_code']; ?></strong></td>
                                            <td><?php echo $cancel['hotel_name']; ?></td>
                                            <td><?php echo formatTanggalIndo(date('Y-m-d', strtotime($cancel['requested_at']))); ?></td>
                                            <td>
                                                <?php
                                                $cancel_badge = [
                                                    'pending' => 'warning',
                                                    'approved' => 'success',
                                                    'rejected' => 'danger'
                                                ];
                                                ?>
                                                <span class="badge bg-<?php echo $cancel_badge[$cancel['cancellation_status']]; ?>">
                                                    <?php echo ucfirst($cancel['cancellation_status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($cancel['cancellation_status'] == 'approved'): ?>
                                                    <?php echo formatRupiah($cancel['refund_amount']); ?>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-check-circle fa-3x mb-3"></i>
                            <p>Tidak ada pengajuan pembatalan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Smooth scroll to sections
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            // Update active state
            document.querySelectorAll('.list-group-item').forEach(item => {
                item.classList.remove('active');
            });
            this.classList.add('active');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>