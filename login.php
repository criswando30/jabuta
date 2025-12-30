<?php
require_once 'config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: " . SITE_URL . "/index.php");
    exit();
}

$page_title = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi';
    } else {
        $stmt = $conn->prepare("SELECT user_id, username, email, password, full_name, user_level FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['user_level'] = $user['user_level'];
                
                // Log activity
                logActivity($conn, $user['user_id'], 'login', 'User login ke sistem', getClientIP());
                
                $_SESSION['success_message'] = 'Selamat datang, ' . $user['full_name'] . '!';
                
                // Redirect based on user level
                if ($user['user_level'] == 'admin' || $user['user_level'] == 'staff') {
                    header("Location: " . SITE_URL . "/admin/dashboard.php");
                } else {
                    header("Location: " . SITE_URL . "/index.php");
                }
                exit();
            } else {
                $error = 'Password salah';
            }
        } else {
            $error = 'Email tidak terdaftar';
        }
        $stmt->close();
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold" style="color: var(--gorga-red);">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </h2>
                        <p class="text-muted">Masuk ke akun JABUTA Anda</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> Email
                            </label>
                            <input type="email" class="form-control form-control-lg" name="email" 
                                   value="<?php echo isset($_POST['email']) ? sanitize($_POST['email']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> Password
                            </label>
                            <input type="password" class="form-control form-control-lg" name="password" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Masuk
                        </button>
                        
                        <div class="text-center">
                            <p class="text-muted">
                                Belum punya akun? 
                                <a href="register.php" style="color: var(--gorga-red);">Daftar Sekarang</a>
                            </p>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted small mb-2">Demo Account:</p>
                        <p class="small">
                            <strong>Admin:</strong> admin@jabuta.com / admin123<br>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>