<?php
require_once 'config/config.php';

if (isLoggedIn()) {
    // Log activity
    logActivity($conn, $_SESSION['user_id'], 'logout', 'User logout dari sistem', getClientIP());
    
    // Destroy session
    session_destroy();
    
    $_SESSION = array();
    
    // Set success message before destroying session
    session_start();
    $_SESSION['success_message'] = 'Anda telah berhasil logout. Mauliate!';
}

header("Location: " . SITE_URL . "/index.php");
exit();
?>