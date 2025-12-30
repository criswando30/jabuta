<?php
require_once 'config/config.php';
requireLogin();

$page_title = 'Reservasi Hotel';

// Get search parameters
$check_in = isset($_GET['check_in']) ? $_GET['check_in'] : date('Y-m-d');
$check_out = isset($_GET['check_out']) ? $_GET['check_out'] : date('Y-m-d', strtotime('+1 day'));
$adults = isset($_GET['adults']) ? (int)$_GET['adults'] : 1;
$children = isset($_GET['children']) ? (int)$_GET['children'] : 0;
$hotel_id = isset($_GET['hotel_id']) ? (int)$_GET['hotel_id'] : 0;

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotel_id = (int)$_POST['hotel_id'];
    $room_type_id = (int)$_POST['room_type_id'];
    $check_in = sanitize($_POST['check_in']);
    $check_out = sanitize($_POST['check_out']);
    $num_rooms = (int)$_POST['num_rooms'];
    $num_adults = (int)$_POST['num_adults'];
    $num_children = (int)$_POST['num_children'];
    $special_requests = sanitize($_POST['special_requests']);
    $total_price = (float)$_POST['total_price'];
    
    $booking_code = generateBookingCode();
    
    $stmt = $conn->prepare("INSERT INTO reservations (user_id, hotel_id, room_type_id, booking_code, check_in_date, check_out_date, num_rooms, num_adults, num_children, total_price, special_requests, booking_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("iiisssiiisd", $_SESSION['user_id'], $hotel_id, $room_type_id, $booking_code, $check_in, $check_out, $num_rooms, $num_adults, $num_children, $total_price, $special_requests);
    
    if ($stmt->execute()) {
        $reservation_id = $stmt->insert_id;
        
        // Create dummy payment
        $stmt2 = $conn->prepare("INSERT INTO payments (reservation_id, amount, payment_method, payment_status, transaction_id) VALUES (?, ?, 'credit_card', 'pending', ?)");
        $transaction_id = 'TRX-' . time();
        $stmt2->bind_param("ids", $reservation_id, $total_price, $transaction_id);
        $stmt2->execute();
        
        logActivity($conn, $_SESSION['user_id'], 'create_reservation', "Membuat reservasi $booking_code", getClientIP());
        
        $_SESSION['success_message'] = "Reservasi berhasil! Kode booking Anda: <strong>$booking_code</strong>";
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['error_message'] = 'Terjadi kesalahan. Silakan coba lagi.';
    }
    $stmt->close();
}

// Get hotels
$hotels_query = "SELECT * FROM hotels WHERE is_active = 1";
if ($hotel_id > 0) {
    $hotels_query .= " AND hotel_id = $hotel_id";
}
$hotels_result = $conn->query($hotels_query);

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">
                <i class="fas fa-calendar-check"></i> Reservasi Hotel
            </h2>
            <p class="text-muted">Pilih hotel dan kamar sesuai kebutuhan Anda</p>
        </div>
    </div>
    
    <!-- Search Filter -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar"></i> Check-in</label>
                    <input type="date" class="form-control" name="check_in" value="<?php echo $check_in; ?>" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar"></i> Check-out</label>
                    <input type="date" class="form-control" name="check_out" value="<?php echo $check_out; ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-user"></i> Dewasa</label>
                    <input type="number" class="form-control" name="adults" value="<?php echo $adults; ?>" min="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label"><i class="fas fa-child"></i> Anak</label>
                    <input type="number" class="form-control" name="children" value="<?php echo $children; ?>" min="0">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Hotels List -->
    <div class="row">
        <?php 
        $nights = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
        if ($nights < 1) $nights = 1;
        
        while($hotel = $hotels_result->fetch_assoc()): 
            // Get room types for this hotel
            $room_types_query = "SELECT * FROM room_types WHERE hotel_id = {$hotel['hotel_id']} AND is_available = 1";
            $room_types_result = $conn->query($room_types_query);
        ?>
            <div class="col-12 mb-4">
                <div class="card shadow-sm">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="<?php echo UPLOAD_URL . 'hotels/' . $hotel['image']; ?>"
                                 class="img-fluid rounded-start h-100"
                                 style="object-fit: cover;"
                                 alt="<?php echo $hotel['hotel_name']; ?>">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h4 class="card-title fw-bold"><?php echo $hotel['hotel_name']; ?></h4>
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-map-marker-alt text-danger"></i> 
                                            <?php echo $hotel['address']; ?>
                                        </p>
                                    </div>
                                    <span class="badge bg-warning fs-6">
                                        <i class="fas fa-star"></i> <?php echo $hotel['rating']; ?>
                                    </span>
                                </div>
                                
                                <p class="card-text"><?php echo $hotel['description']; ?></p>
                                
                                <div class="mb-3">
                                    <strong>Fasilitas:</strong><br>
                                    <?php 
                                    $facilities = explode(', ', $hotel['facilities']);
                                    foreach($facilities as $facility): 
                                    ?>
                                        <span class="badge bg-light text-dark me-1 mb-1">
                                            <i class="fas fa-check text-success"></i> <?php echo $facility; ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                                
                                <hr>
                                
                                <h5 class="mb-3">Tipe Kamar Tersedia:</h5>
                                <?php while($room = $room_types_result->fetch_assoc()): ?>
                                    <div class="card mb-2 border">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-3">
                                                    <img src="<?php echo UPLOAD_URL . 'rooms/' . $room['image']; ?>"
                                                         class="img-fluid rounded"
                                                         alt="<?php echo $room['type_name']; ?>">
                                                </div>
                                                <div class="col-md-5">
                                                    <h6 class="fw-bold"><?php echo $room['type_name']; ?></h6>
                                                    <p class="small text-muted mb-2"><?php echo $room['description']; ?></p>
                                                    <p class="small mb-1">
                                                        <i class="fas fa-users"></i> Kapasitas: <?php echo $room['capacity']; ?> orang
                                                    </p>
                                                    <div>
                                                        <?php
                                                        $room_facilities = explode(', ', $room['facilities']);
                                                        foreach(array_slice($room_facilities, 0, 3) as $fac):
                                                        ?>
                                                            <span class="badge bg-light text-dark">
                                                                <i class="fas fa-check-circle text-success"></i> <?php echo strip_tags($fac); ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <div class="mb-2">
                                                        <small class="text-muted">Harga per malam</small>
                                                        <h4 class="text-primary fw-bold mb-0">
                                                            <?php echo formatRupiah($room['price_per_night']); ?>
                                                        </h4>
                                                    </div>
                                                    <button type="button" class="btn btn-primary btn-sm w-100" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#bookingModal"
                                                            onclick="setBookingData(<?php echo $hotel['hotel_id']; ?>, <?php echo $room['room_type_id']; ?>, '<?php echo $hotel['hotel_name']; ?>', '<?php echo $room['type_name']; ?>', <?php echo $room['price_per_night']; ?>, <?php echo $nights; ?>)">
                                                        <i class="fas fa-calendar-check"></i> Pesan Sekarang
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--gorga-red), #8B1428); color: white;">
                <h5 class="modal-title"><i class="fas fa-calendar-check"></i> Konfirmasi Reservasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="hotel_id" id="modal_hotel_id">
                    <input type="hidden" name="room_type_id" id="modal_room_type_id">
                    <input type="hidden" name="total_price" id="modal_total_price">
                    
                    <div class="alert alert-info">
                        <h6 class="mb-2" id="modal_hotel_name"></h6>
                        <p class="mb-0" id="modal_room_name"></p>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Check-in</label>
                            <input type="date" class="form-control" name="check_in" id="modal_check_in" value="<?php echo $check_in; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Check-out</label>
                            <input type="date" class="form-control" name="check_out" id="modal_check_out" value="<?php echo $check_out; ?>" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Kamar</label>
                            <input type="number" class="form-control" name="num_rooms" id="modal_num_rooms" value="1" min="1" max="10" required onchange="calculateTotal()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dewasa</label>
                            <input type="number" class="form-control" name="num_adults" value="<?php echo $adults; ?>" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Anak-anak</label>
                            <input type="number" class="form-control" name="num_children" value="<?php echo $children; ?>" min="0">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Permintaan Khusus (opsional)</label>
                        <textarea class="form-control" name="special_requests" rows="3" placeholder="Contoh: Non-smoking room, Extra bed, dll"></textarea>
                    </div>
                    
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="mb-3">Rincian Harga:</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Harga per malam:</span>
                                <span id="price_per_night"></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Jumlah malam:</span>
                                <span id="total_nights"><?php echo $nights; ?> malam</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Jumlah kamar:</span>
                                <span id="display_rooms">1 kamar</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong class="text-primary fs-5" id="display_total"></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Konfirmasi & Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentPrice = 0;
let currentNights = <?php echo $nights; ?>;

function setBookingData(hotelId, roomTypeId, hotelName, roomName, price, nights) {
    document.getElementById('modal_hotel_id').value = hotelId;
    document.getElementById('modal_room_type_id').value = roomTypeId;
    document.getElementById('modal_hotel_name').textContent = hotelName;
    document.getElementById('modal_room_name').textContent = roomName;
    document.getElementById('price_per_night').textContent = formatRupiah(price);
    
    currentPrice = price;
    currentNights = nights;
    
    calculateTotal();
}

function calculateTotal() {
    const numRooms = parseInt(document.getElementById('modal_num_rooms').value) || 1;
    const total = currentPrice * currentNights * numRooms;
    
    document.getElementById('display_rooms').textContent = numRooms + ' kamar';
    document.getElementById('display_total').textContent = formatRupiah(total);
    document.getElementById('modal_total_price').value = total;
}

function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
}
</script>

<?php include 'includes/footer.php'; ?>