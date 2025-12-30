<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Manajemen Kamar';

// Handle delete room type
if (isset($_GET['delete_type'])) {
    $room_type_id = (int)$_GET['delete_type'];
    
    $stmt = $conn->prepare("DELETE FROM room_types WHERE room_type_id = ?");
    $stmt->bind_param("i", $room_type_id);
    
    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'delete_room_type', "Menghapus tipe kamar ID: $room_type_id", getClientIP());
        $_SESSION['success_message'] = 'Tipe kamar berhasil dihapus';
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus tipe kamar';
    }
    $stmt->close();
    
    header("Location: manage_rooms.php");
    exit();
}

// Handle add/edit room type
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['room_type_form'])) {
    $room_type_id = isset($_POST['room_type_id']) ? (int)$_POST['room_type_id'] : 0;
    $hotel_id = (int)$_POST['hotel_id'];
    $type_name = sanitize($_POST['type_name']);
    $description = sanitize($_POST['description']);
    $capacity = (int)$_POST['capacity'];
    $price_per_night = (float)$_POST['price_per_night'];
    $facilities = sanitize($_POST['facilities']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    
    // Handle image upload
    $image_filename = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image'], 'rooms');
        if ($upload_result['success']) {
            $image_filename = $upload_result['filename'];
        }
    }
    
    if ($room_type_id > 0) {
        // Update
        if ($image_filename) {
            $stmt = $conn->prepare("UPDATE room_types SET hotel_id = ?, type_name = ?, description = ?, capacity = ?, price_per_night = ?, image = ?, facilities = ?, is_available = ? WHERE room_type_id = ?");
            $stmt->bind_param("issidssii", $hotel_id, $type_name, $description, $capacity, $price_per_night, $image_filename, $facilities, $is_available, $room_type_id);
        } else {
            $stmt = $conn->prepare("UPDATE room_types SET hotel_id = ?, type_name = ?, description = ?, capacity = ?, price_per_night = ?, facilities = ?, is_available = ? WHERE room_type_id = ?");
            $stmt->bind_param("issidsii", $hotel_id, $type_name, $description, $capacity, $price_per_night, $facilities, $is_available, $room_type_id);
        }
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'update_room_type', "Update tipe kamar ID: $room_type_id", getClientIP());
            $_SESSION['success_message'] = 'Tipe kamar berhasil diupdate';
        }
    } else {
        // Add new
        $image_filename = $image_filename ?: 'default-room.jpg';
        $stmt = $conn->prepare("INSERT INTO room_types (hotel_id, type_name, description, capacity, price_per_night, image, facilities, is_available) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issidssi", $hotel_id, $type_name, $description, $capacity, $price_per_night, $image_filename, $facilities, $is_available);
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'create_room_type', "Menambah tipe kamar: $type_name", getClientIP());
            $_SESSION['success_message'] = 'Tipe kamar berhasil ditambahkan';
        }
    }
    $stmt->close();
    
    header("Location: manage_rooms.php");
    exit();
}

// Handle add room
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['room_form'])) {
    $room_type_id = (int)$_POST['room_type_id_room'];
    $room_number = sanitize($_POST['room_number']);
    $status = sanitize($_POST['status']);

    $stmt = $conn->prepare("INSERT INTO rooms (room_type_id, room_number, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $room_type_id, $room_number, $status);

    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'create_room', "Menambah kamar: $room_number", getClientIP());
        $_SESSION['success_message'] = 'Kamar berhasil ditambahkan';
    } else {
        $_SESSION['error_message'] = 'Gagal menambahkan kamar';
    }
    $stmt->close();

    header("Location: manage_rooms.php");
    exit();
}

// Handle edit room
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_room_form'])) {
    $room_id = (int)$_POST['room_id'];
    $room_number = sanitize($_POST['edit_room_number']);
    $status = sanitize($_POST['edit_status']);

    $stmt = $conn->prepare("UPDATE rooms SET room_number = ?, status = ? WHERE room_id = ?");
    $stmt->bind_param("ssi", $room_number, $status, $room_id);

    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'update_room', "Update kamar ID: $room_id", getClientIP());
        $_SESSION['success_message'] = 'Kamar berhasil diupdate';
    } else {
        $_SESSION['error_message'] = 'Gagal mengupdate kamar';
    }
    $stmt->close();

    header("Location: manage_rooms.php");
    exit();
}

// Handle delete room
if (isset($_GET['delete_room'])) {
    $room_id = (int)$_GET['delete_room'];

    $stmt = $conn->prepare("DELETE FROM rooms WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);

    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'delete_room', "Menghapus kamar ID: $room_id", getClientIP());
        $_SESSION['success_message'] = 'Kamar berhasil dihapus';
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus kamar';
    }
    $stmt->close();

    header("Location: manage_rooms.php");
    exit();
}

// Get all hotels
$hotels_result = $conn->query("SELECT hotel_id, hotel_name FROM hotels ORDER BY hotel_name");

// Get all room types with hotel info
$room_types_query = "
    SELECT rt.*, h.hotel_name, 
           (SELECT COUNT(*) FROM rooms r WHERE r.room_type_id = rt.room_type_id) as room_count
    FROM room_types rt
    JOIN hotels h ON rt.hotel_id = h.hotel_id
    ORDER BY h.hotel_name, rt.type_name
";
$room_types_result = $conn->query($room_types_query);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-bed"></i> Manajemen Kamar
            </h2>
            <p class="text-muted mb-0">Kelola tipe kamar dan nomor kamar</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roomTypeModal" onclick="resetRoomTypeForm()">
                <i class="fas fa-plus"></i> Tambah Tipe Kamar
            </button>
        </div>
    </div>
    
    <div class="row">
        <?php while($room_type = $room_types_result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img src="<?php echo UPLOAD_URL . 'rooms/' . $room_type['image']; ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;"
                             alt="<?php echo $room_type['type_name']; ?>"
                             onerror="this.src='../assets/images/room-placeholder.jpg'">
                        <?php if ($room_type['is_available']): ?>
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Tersedia</span>
                        <?php else: ?>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Tidak Tersedia</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo $room_type['hotel_name']; ?></span>
                        <h5 class="card-title fw-bold"><?php echo $room_type['type_name']; ?></h5>
                        <p class="card-text small text-muted">
                            <?php echo substr($room_type['description'], 0, 80); ?>...
                        </p>
                        
                        <div class="mb-2">
                            <small><i class="fas fa-users"></i> Kapasitas: <?php echo $room_type['capacity']; ?> orang</small><br>
                            <small><i class="fas fa-door-closed"></i> Jumlah kamar: <?php echo $room_type['room_count']; ?></small>
                        </div>
                        
                        <h5 class="text-primary mb-3">
                            <?php echo formatRupiah($room_type['price_per_night']); ?>
                            <small class="text-muted">/malam</small>
                        </h5>
                        
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-sm btn-success" 
                                    onclick="addRoom(<?php echo $room_type['room_type_id']; ?>, '<?php echo $room_type['type_name']; ?>')">
                                <i class="fas fa-plus"></i> Tambah Nomor Kamar
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#roomTypeModal"
                                        onclick="editRoomType(<?php echo $room_type['room_type_id']; ?>, '<?php echo addslashes($room_type['hotel_id']); ?>', '<?php echo addslashes($room_type['type_name']); ?>', '<?php echo addslashes($room_type['description']); ?>', '<?php echo addslashes($room_type['capacity']); ?>', '<?php echo addslashes($room_type['price_per_night']); ?>', '<?php echo addslashes($room_type['facilities']); ?>', '<?php echo $room_type['is_available']; ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?delete_type=<?php echo $room_type['room_type_id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus tipe kamar ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Room Type Modal -->
<div class="modal fade" id="roomTypeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="roomTypeModalTitle">
                    <i class="fas fa-bed"></i> Tambah Tipe Kamar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="room_type_form" value="1">
                <div class="modal-body">
                    <input type="hidden" name="room_type_id" id="room_type_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Hotel *</label>
                        <select class="form-select" name="hotel_id" id="hotel_id" required>
                            <option value="">-- Pilih Hotel --</option>
                            <?php 
                            $hotels_result->data_seek(0);
                            while($hotel = $hotels_result->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $hotel['hotel_id']; ?>">
                                    <?php echo $hotel['hotel_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Tipe Kamar *</label>
                            <input type="text" class="form-control" name="type_name" id="type_name" 
                                   placeholder="Standard Room, Deluxe, Suite" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kapasitas (orang) *</label>
                            <input type="number" class="form-control" name="capacity" id="capacity" 
                                   min="1" max="10" value="2" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi *</label>
                        <textarea class="form-control" name="description" id="rt_description" rows="2" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Harga per Malam (Rp) *</label>
                        <input type="number" class="form-control" name="price_per_night" id="price_per_night" 
                               min="0" step="1000" placeholder="500000" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Fasilitas *</label>
                        <input type="text" class="form-control" name="facilities" id="rt_facilities" 
                               placeholder="AC, TV, WiFi, Kamar Mandi Dalam" required>
                        <small class="text-muted">Pisahkan dengan koma</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Foto Kamar</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="is_available" id="is_available" checked>
                        <label class="form-check-label" for="is_available">
                            Tersedia untuk booking
                        </label>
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

<!-- Add Room Modal -->
<div class="modal fade" id="roomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-door-closed"></i> Tambah Nomor Kamar
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="room_form" value="1">
                <div class="modal-body">
                    <input type="hidden" name="room_type_id_room" id="room_type_id_room">
                    
                    <div class="alert alert-info">
                        <strong>Tipe Kamar:</strong> <span id="room_type_name_display"></span>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nomor Kamar *</label>
                        <input type="text" class="form-control" name="room_number" 
                               placeholder="101, 201, A-101" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="status" required>
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetRoomTypeForm() {
    document.getElementById('roomTypeModalTitle').innerHTML = '<i class="fas fa-bed"></i> Tambah Tipe Kamar';
    document.getElementById('room_type_id').value = '';
    document.getElementById('hotel_id').value = '';
    document.getElementById('type_name').value = '';
    document.getElementById('rt_description').value = '';
    document.getElementById('capacity').value = '2';
    document.getElementById('price_per_night').value = '';
    document.getElementById('rt_facilities').value = '';
    document.getElementById('is_available').checked = true;
}

function editRoomType(room_type_id, hotel_id, type_name, description, capacity, price_per_night, facilities, is_available) {
    document.getElementById('roomTypeModalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Tipe Kamar';
    document.getElementById('room_type_id').value = room_type_id;
    document.getElementById('hotel_id').value = hotel_id;
    document.getElementById('type_name').value = type_name;
    document.getElementById('rt_description').value = description;
    document.getElementById('capacity').value = capacity;
    document.getElementById('price_per_night').value = price_per_night;
    document.getElementById('rt_facilities').value = facilities;
    document.getElementById('is_available').checked = is_available == 1;
}

function addRoom(roomTypeId, roomTypeName) {
    document.getElementById('room_type_id_room').value = roomTypeId;
    document.getElementById('room_type_name_display').textContent = roomTypeName;
    
    var modal = new bootstrap.Modal(document.getElementById('roomModal'));
    modal.show();
}
</script>
<?php include '../includes/footer.php'; ?>
