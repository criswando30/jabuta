<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Manajemen Reservasi';

// Handle delete reservation
if (isset($_GET['delete']) && $_SESSION['user_level'] == 'admin') {
    $reservation_id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM reservations WHERE reservation_id = ?");
    $stmt->bind_param("i", $reservation_id);

    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'delete_reservation', "Menghapus reservasi ID: $reservation_id", getClientIP());
        $_SESSION['success_message'] = 'Reservasi berhasil dihapus';
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus reservasi';
    }
    $stmt->close();

    header("Location: manage_reservations.php");
    exit();
}

// Handle add/edit reservation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reservation_id = isset($_POST['reservation_id']) ? (int)$_POST['reservation_id'] : 0;
    $user_id = (int)$_POST['user_id'];
    $hotel_id = (int)$_POST['hotel_id'];
    $room_type_id = (int)$_POST['room_type_id'];
    $check_in_date = sanitize($_POST['check_in_date']);
    $check_out_date = sanitize($_POST['check_out_date']);
    $num_rooms = (int)$_POST['num_rooms'];
    $num_adults = (int)$_POST['num_adults'];
    $num_children = (int)$_POST['num_children'];
    $total_price = floatval($_POST['total_price']);
    $special_requests = sanitize($_POST['special_requests']);
    $booking_status = sanitize($_POST['booking_status']);

    if ($reservation_id > 0) {
        // Update reservation
        $stmt = $conn->prepare("UPDATE reservations SET user_id = ?, hotel_id = ?, room_type_id = ?, check_in_date = ?, check_out_date = ?, num_rooms = ?, num_adults = ?, num_children = ?, total_price = ?, special_requests = ?, booking_status = ? WHERE reservation_id = ?");
        $stmt->bind_param("iiissiiidssi", $user_id, $hotel_id, $room_type_id, $check_in_date, $check_out_date, $num_rooms, $num_adults, $num_children, $total_price, $special_requests, $booking_status, $reservation_id);

        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'update_reservation', "Update reservasi ID: $reservation_id", getClientIP());
            $_SESSION['success_message'] = 'Reservasi berhasil diupdate';
        } else {
            $_SESSION['error_message'] = 'Gagal update reservasi';
        }
    } else {
        // Add new reservation
        $booking_code = 'BK-' . time() . rand(100, 999);
        $stmt = $conn->prepare("INSERT INTO reservations (user_id, hotel_id, room_type_id, booking_code, check_in_date, check_out_date, num_rooms, num_adults, num_children, total_price, special_requests, booking_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisssiiidss", $user_id, $hotel_id, $room_type_id, $booking_code, $check_in_date, $check_out_date, $num_rooms, $num_adults, $num_children, $total_price, $special_requests, $booking_status);

        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'create_reservation', "Menambah reservasi baru: $booking_code", getClientIP());
            $_SESSION['success_message'] = 'Reservasi berhasil ditambahkan';
        } else {
            $_SESSION['error_message'] = 'Gagal menambahkan reservasi';
        }
    }
    $stmt->close();

    header("Location: manage_reservations.php");
    exit();
}

// Get all reservations with user and hotel info
$reservations_query = "
    SELECT r.*, u.username, u.full_name, h.hotel_name
    FROM reservations r
    JOIN users u ON r.user_id = u.user_id
    JOIN hotels h ON r.hotel_id = h.hotel_id
    ORDER BY r.created_at DESC
";
$reservations_result = $conn->query($reservations_query);

// Get users for dropdown
$users_query = "SELECT user_id, username, full_name FROM users ORDER BY username";
$users_result = $conn->query($users_query);

// Get hotels for dropdown
$hotels_query = "SELECT hotel_id, hotel_name FROM hotels WHERE is_active = 1 ORDER BY hotel_name";
$hotels_result = $conn->query($hotels_query);

// Get room types for dropdown
$room_types_query = "SELECT room_type_id, type_name FROM room_types ORDER BY type_name";
$room_types_result = $conn->query($room_types_query);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-calendar-check"></i> Manajemen Reservasi
            </h2>
            <p class="text-muted mb-0">Kelola reservasi dan status pemesanan</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reservationModal" onclick="resetForm()">
                <i class="fas fa-plus"></i> Tambah Reservasi
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Booking</th>
                            <th>Pelanggan</th>
                            <th>Hotel</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($reservation = $reservations_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $reservation['reservation_id']; ?></td>
                                <td><strong><?php echo $reservation['booking_code']; ?></strong></td>
                                <td><?php echo $reservation['full_name']; ?> (<?php echo $reservation['username']; ?>)</td>
                                <td><?php echo $reservation['hotel_name']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['check_in_date'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['check_out_date'])); ?></td>
                                <td>
                                    <?php
                                    $badge_color = [
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'checked_in' => 'info',
                                        'completed' => 'primary',
                                        'cancelled' => 'danger'
                                    ];
                                    ?>
                                    <span class="badge bg-<?php echo $badge_color[$reservation['booking_status']] ?? 'secondary'; ?>">
                                        <?php echo ucfirst($reservation['booking_status']); ?>
                                    </span>
                                </td>
                                <td>Rp <?php echo number_format($reservation['total_price'], 0, ',', '.'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['created_at'])); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning"
                                            onclick="editReservation(<?php echo htmlspecialchars(json_encode($reservation)); ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($_SESSION['user_level'] == 'admin'): ?>
                                        <a href="?delete=<?php echo $reservation['reservation_id']; ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus reservasi ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Reservation Modal -->
<div class="modal fade" id="reservationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-calendar-plus"></i> Tambah Reservasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="reservation_id" id="reservation_id">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Pelanggan *</label>
                                <select class="form-select" name="user_id" id="user_id" required>
                                    <option value="">Pilih Pelanggan</option>
                                    <?php while($user = $users_result->fetch_assoc()): ?>
                                        <option value="<?php echo $user['user_id']; ?>">
                                            <?php echo $user['full_name']; ?> (<?php echo $user['username']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Hotel *</label>
                                <select class="form-select" name="hotel_id" id="hotel_id" required>
                                    <option value="">Pilih Hotel</option>
                                    <?php mysqli_data_seek($hotels_result, 0); ?>
                                    <?php while($hotel = $hotels_result->fetch_assoc()): ?>
                                        <option value="<?php echo $hotel['hotel_id']; ?>">
                                            <?php echo $hotel['hotel_name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipe Kamar *</label>
                                <select class="form-select" name="room_type_id" id="room_type_id" required>
                                    <option value="">Pilih Tipe Kamar</option>
                                    <?php while($room_type = $room_types_result->fetch_assoc()): ?>
                                        <option value="<?php echo $room_type['room_type_id']; ?>">
                                            <?php echo $room_type['type_name']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status Booking *</label>
                                <select class="form-select" name="booking_status" id="booking_status" required>
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="checked_in">Checked In</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Check-in Date *</label>
                                <input type="date" class="form-control" name="check_in_date" id="check_in_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Check-out Date *</label>
                                <input type="date" class="form-control" name="check_out_date" id="check_out_date" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Jumlah Kamar *</label>
                                <input type="number" class="form-control" name="num_rooms" id="num_rooms" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Dewasa *</label>
                                <input type="number" class="form-control" name="num_adults" id="num_adults" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Anak-anak</label>
                                <input type="number" class="form-control" name="num_children" id="num_children" min="0" value="0">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Harga *</label>
                        <input type="number" class="form-control" name="total_price" id="total_price" step="0.01" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Permintaan Khusus</label>
                        <textarea class="form-control" name="special_requests" id="special_requests" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-calendar-plus"></i> Tambah Reservasi';
    document.getElementById('reservation_id').value = '';
    document.getElementById('user_id').value = '';
    document.getElementById('hotel_id').value = '';
    document.getElementById('room_type_id').value = '';
    document.getElementById('check_in_date').value = '';
    document.getElementById('check_out_date').value = '';
    document.getElementById('num_rooms').value = '';
    document.getElementById('num_adults').value = '';
    document.getElementById('num_children').value = '0';
    document.getElementById('total_price').value = '';
    document.getElementById('special_requests').value = '';
    document.getElementById('booking_status').value = 'pending';
}

function editReservation(reservation) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-calendar-edit"></i> Edit Reservasi';
    document.getElementById('reservation_id').value = reservation.reservation_id;
    document.getElementById('user_id').value = reservation.user_id;
    document.getElementById('hotel_id').value = reservation.hotel_id;
    document.getElementById('room_type_id').value = reservation.room_type_id;
    document.getElementById('check_in_date').value = reservation.check_in_date;
    document.getElementById('check_out_date').value = reservation.check_out_date;
    document.getElementById('num_rooms').value = reservation.num_rooms;
    document.getElementById('num_adults').value = reservation.num_adults;
    document.getElementById('num_children').value = reservation.num_children;
    document.getElementById('total_price').value = reservation.total_price;
    document.getElementById('special_requests').value = reservation.special_requests;
    document.getElementById('booking_status').value = reservation.booking_status;

    var modal = new bootstrap.Modal(document.getElementById('reservationModal'));
    modal.show();
}
</script>

<?php include '../includes/footer.php'; ?>