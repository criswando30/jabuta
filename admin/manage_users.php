<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Manajemen User';

// Handle delete user
if (isset($_GET['delete']) && $_SESSION['user_level'] == 'admin') {
    $user_id = (int)$_GET['delete'];
    
    // Prevent deleting own account
    if ($user_id != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'delete_user', "Menghapus user ID: $user_id", getClientIP());
            $_SESSION['success_message'] = 'User berhasil dihapus';
        } else {
            $_SESSION['error_message'] = 'Gagal menghapus user';
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = 'Tidak dapat menghapus akun sendiri';
    }
    
    header("Location: manage_users.php");
    exit();
}

// Handle add/edit user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $user_level = sanitize($_POST['user_level']);
    $password = $_POST['password'];
    
    if ($user_id > 0) {
        // Update user
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, full_name = ?, phone = ?, user_level = ? WHERE user_id = ?");
            $stmt->bind_param("ssssssi", $username, $email, $hashed, $full_name, $phone, $user_level, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, full_name = ?, phone = ?, user_level = ? WHERE user_id = ?");
            $stmt->bind_param("sssssi", $username, $email, $full_name, $phone, $user_level, $user_id);
        }
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'update_user', "Update user ID: $user_id", getClientIP());
            $_SESSION['success_message'] = 'User berhasil diupdate';
        } else {
            $_SESSION['error_message'] = 'Gagal update user';
        }
    } else {
        // Add new user
        if (empty($password)) {
            $_SESSION['error_message'] = 'Password harus diisi untuk user baru';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, user_level) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $username, $email, $hashed, $full_name, $phone, $user_level);
            
            if ($stmt->execute()) {
                logActivity($conn, $_SESSION['user_id'], 'create_user', "Menambah user baru: $username", getClientIP());
                $_SESSION['success_message'] = 'User berhasil ditambahkan';
            } else {
                $_SESSION['error_message'] = 'Gagal menambahkan user';
            }
        }
    }
    $stmt->close();
    
    header("Location: manage_users.php");
    exit();
}

// Get all users
$users_query = "SELECT * FROM users ORDER BY created_at DESC";
$users_result = $conn->query($users_query);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-users"></i> Manajemen User
            </h2>
            <p class="text-muted mb-0">Kelola user dan hak akses</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal" onclick="resetForm()">
                <i class="fas fa-plus"></i> Tambah User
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
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Level</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $user['user_id']; ?></td>
                                <td><strong><?php echo $user['username']; ?></strong></td>
                                <td><?php echo $user['full_name']; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['phone'] ?: '-'; ?></td>
                                <td>
                                    <?php
                                    $badge_color = [
                                        'admin' => 'danger',
                                        'staff' => 'warning',
                                        'user' => 'primary'
                                    ];
                                    ?>
                                    <span class="badge bg-<?php echo $badge_color[$user['user_level']]; ?>">
                                        <?php echo ucfirst($user['user_level']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-warning" 
                                            onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($user['user_id'] != $_SESSION['user_id'] && $_SESSION['user_level'] == 'admin'): ?>
                                        <a href="?delete=<?php echo $user['user_id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus user ini?')">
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

<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus"></i> Tambah User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="user_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" class="form-control" name="username" id="username" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="full_name" id="full_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="tel" class="form-control" name="phone" id="phone">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password <span id="password_note">(kosongkan jika tidak diubah)</span></label>
                        <input type="password" class="form-control" name="password" id="password">
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Level User *</label>
                        <select class="form-select" name="user_level" id="user_level" required>
                            <option value="user">User (Customer)</option>
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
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
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Tambah User';
    document.getElementById('user_id').value = '';
    document.getElementById('username').value = '';
    document.getElementById('email').value = '';
    document.getElementById('full_name').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('password').value = '';
    document.getElementById('user_level').value = 'user';
    document.getElementById('password').required = true;
    document.getElementById('password_note').style.display = 'none';
}

function editUser(user) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Edit User';
    document.getElementById('user_id').value = user.user_id;
    document.getElementById('username').value = user.username;
    document.getElementById('email').value = user.email;
    document.getElementById('full_name').value = user.full_name;
    document.getElementById('phone').value = user.phone || '';
    document.getElementById('user_level').value = user.user_level;
    document.getElementById('password').required = false;
    document.getElementById('password_note').style.display = 'inline';
    
    var modal = new bootstrap.Modal(document.getElementById('userModal'));
    modal.show();
}
</script>

<?php include '../includes/footer.php'; ?>