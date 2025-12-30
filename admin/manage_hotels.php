<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Manajemen Hotel';

// Handle delete hotel
if (isset($_GET['delete'])) {
    $hotel_id = (int)$_GET['delete'];
    
    $stmt = $conn->prepare("DELETE FROM hotels WHERE hotel_id = ?");
    $stmt->bind_param("i", $hotel_id);
    
    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'delete_hotel', "Menghapus hotel ID: $hotel_id", getClientIP());
        $_SESSION['success_message'] = 'Hotel berhasil dihapus';
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus hotel';
    }
    $stmt->close();
    
    header("Location: manage_hotels.php");
    exit();
}

// Handle add/edit hotel
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hotel_id = isset($_POST['hotel_id']) ? (int)$_POST['hotel_id'] : 0;
    $hotel_name = sanitize($_POST['hotel_name']);
    $description = sanitize($_POST['description']);
    $address = sanitize($_POST['address']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $facilities = sanitize($_POST['facilities']);
    $rating = (float)$_POST['rating'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle image upload
    $image_filename = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image'], 'hotels');
        if ($upload_result['success']) {
            $image_filename = $upload_result['filename'];
        } else {
            $_SESSION['error_message'] = $upload_result['message'];
        }
    }
    
    if ($hotel_id > 0) {
        // Update hotel
        if ($image_filename) {
            $stmt = $conn->prepare("UPDATE hotels SET hotel_name = ?, description = ?, address = ?, phone = ?, email = ?, image = ?, facilities = ?, rating = ?, is_active = ? WHERE hotel_id = ?");
            $stmt->bind_param("sssssssdii", $hotel_name, $description, $address, $phone, $email, $image_filename, $facilities, $rating, $is_active, $hotel_id);
        } else {
            $stmt = $conn->prepare("UPDATE hotels SET hotel_name = ?, description = ?, address = ?, phone = ?, email = ?, facilities = ?, rating = ?, is_active = ? WHERE hotel_id = ?");
            $stmt->bind_param("ssssssdii", $hotel_name, $description, $address, $phone, $email, $facilities, $rating, $is_active, $hotel_id);
        }
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'update_hotel', "Update hotel ID: $hotel_id", getClientIP());
            $_SESSION['success_message'] = 'Hotel berhasil diupdate';
        } else {
            $_SESSION['error_message'] = 'Gagal update hotel';
        }
    } else {
        // Add new hotel
        $image_filename = $image_filename ?: 'default-hotel.jpg';
        $stmt = $conn->prepare("INSERT INTO hotels (hotel_name, description, address, phone, email, image, facilities, rating, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssdi", $hotel_name, $description, $address, $phone, $email, $image_filename, $facilities, $rating, $is_active);
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'create_hotel', "Menambah hotel baru: $hotel_name", getClientIP());
            $_SESSION['success_message'] = 'Hotel berhasil ditambahkan';
        } else {
            $_SESSION['error_message'] = 'Gagal menambahkan hotel';
        }
    }
    $stmt->close();
    
    header("Location: manage_hotels.php");
    exit();
}

// Get all hotels
$hotels_result = $conn->query("SELECT * FROM hotels ORDER BY created_at DESC");

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-hotel"></i> Manajemen Hotel
            </h2>
            <p class="text-muted mb-0">Kelola daftar hotel dan informasinya</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#hotelModal" onclick="resetForm()">
                <i class="fas fa-plus"></i> Tambah Hotel
            </button>
        </div>
    </div>
    
    <div class="row">
        <?php while($hotel = $hotels_result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img src="<?php echo UPLOAD_URL . 'hotels/' . $hotel['image']; ?>"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;"
                             alt="<?php echo $hotel['hotel_name']; ?>"
                             onerror="this.src='../assets/images/hotel-placeholder.jpg'">
                        <?php if ($hotel['is_active']): ?>
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Nonaktif</span>
                        <?php endif; ?>
                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                            <i class="fas fa-star"></i> <?php echo $hotel['rating']; ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?php echo $hotel['hotel_name']; ?></h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt text-danger"></i> 
                            <?php echo substr($hotel['address'], 0, 50); ?>...
                        </p>
                        <p class="card-text small text-muted">
                            <?php echo substr($hotel['description'], 0, 100); ?>...
                        </p>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-phone"></i> <?php echo $hotel['phone']; ?>
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-warning flex-grow-1" 
                                    onclick='editHotel(<?php echo json_encode($hotel); ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="?delete=<?php echo $hotel['hotel_id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Yakin ingin menghapus hotel ini?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Hotel Modal -->
<div class="modal fade" id="hotelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-hotel"></i> Tambah Hotel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="hotel_id" id="hotel_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Hotel *</label>
                            <input type="text" class="form-control" name="hotel_name" id="hotel_name" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rating (0-5) *</label>
                            <input type="number" class="form-control" name="rating" id="rating" 
                                   min="0" max="5" step="0.1" value="4.0" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi *</label>
                        <textarea class="form-control" name="description" id="description" rows="3" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat *</label>
                        <textarea class="form-control" name="address" id="address" rows="2" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telepon *</label>
                            <input type="tel" class="form-control" name="phone" id="phone" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" id="hotel_email" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Fasilitas *</label>
                        <input type="text" class="form-control" name="facilities" id="facilities" 
                               placeholder="WiFi Gratis, Kolam Renang, Restaurant, Spa" required>
                        <small class="text-muted">Pisahkan dengan koma</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Foto Hotel</label>
                        <input type="file" class="form-control" name="image" id="image" accept="image/*">
                        <small class="text-muted">Maksimal 5MB (JPG, PNG, GIF)</small>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="is_active" id="is_active" checked>
                        <label class="form-check-label" for="is_active">
                            Hotel Aktif (tampil di daftar)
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

<script>
function resetForm() {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-hotel"></i> Tambah Hotel';
    document.getElementById('hotel_id').value = '';
    document.getElementById('hotel_name').value = '';
    document.getElementById('description').value = '';
    document.getElementById('address').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('hotel_email').value = '';
    document.getElementById('facilities').value = '';
    document.getElementById('rating').value = '4.0';
    document.getElementById('is_active').checked = true;
}

function editHotel(hotel) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Hotel';
    document.getElementById('hotel_id').value = hotel.hotel_id;
    document.getElementById('hotel_name').value = hotel.hotel_name;
    document.getElementById('description').value = hotel.description;
    document.getElementById('address').value = hotel.address;
    document.getElementById('phone').value = hotel.phone;
    document.getElementById('hotel_email').value = hotel.email;
    document.getElementById('facilities').value = hotel.facilities;
    document.getElementById('rating').value = hotel.rating;
    document.getElementById('is_active').checked = hotel.is_active == 1;
    document.getElementById('image').value = '';

    var modal = new bootstrap.Modal(document.getElementById('hotelModal'));
    modal.show();
}
</script>

<?php include '../includes/footer.php'; ?>