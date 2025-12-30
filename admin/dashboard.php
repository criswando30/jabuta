    <?php
    require_once '../config/config.php';

    requireAdmin();

    $page_title = 'Dashboard Admin';

    // Get statistics with error handling
    $user_count_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE user_level = 'user'");
    $user_count = $user_count_result ? $user_count_result->fetch_assoc()['count'] : 0;

    $admin_count_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE user_level IN ('admin', 'staff')");
    $admin_count = $admin_count_result ? $admin_count_result->fetch_assoc()['count'] : 0;

    $total_users = $user_count + $admin_count;

    $hotel_count_result = $conn->query("SELECT COUNT(*) as count FROM hotels WHERE is_active = 1");
    $hotel_count = $hotel_count_result ? $hotel_count_result->fetch_assoc()['count'] : 0;

    $room_count_result = $conn->query("SELECT COUNT(*) as count FROM rooms r JOIN room_types rt ON r.room_type_id = rt.room_type_id JOIN hotels h ON rt.hotel_id = h.hotel_id WHERE h.is_active = 1 AND rt.is_active = 1");
    $room_count = $room_count_result ? $room_count_result->fetch_assoc()['count'] : 0;

    $reservation_count_result = $conn->query("SELECT COUNT(*) as count FROM reservations");
    $reservation_count = $reservation_count_result ? $reservation_count_result->fetch_assoc()['count'] : 0;

    $pending_reservations_result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE booking_status = 'pending'");
    $pending_reservations = $pending_reservations_result ? $pending_reservations_result->fetch_assoc()['count'] : 0;

    $confirmed_reservations_result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE booking_status = 'confirmed'");
    $confirmed_reservations = $confirmed_reservations_result ? $confirmed_reservations_result->fetch_assoc()['count'] : 0;

    $cancelled_reservations_result = $conn->query("SELECT COUNT(*) as count FROM reservations WHERE booking_status = 'cancelled'");
    $cancelled_reservations = $cancelled_reservations_result ? $cancelled_reservations_result->fetch_assoc()['count'] : 0;

    $blog_count_result = $conn->query("SELECT COUNT(*) as count FROM blog_posts WHERE is_published = 1");
    $blog_count = $blog_count_result ? $blog_count_result->fetch_assoc()['count'] : 0;

    // Get recent reservations with error handling
    $recent_reservations_query = "
        SELECT r.*, u.username, h.hotel_name
        FROM reservations r
        JOIN users u ON r.user_id = u.user_id
        JOIN hotels h ON r.hotel_id = h.hotel_id
        ORDER BY r.created_at DESC LIMIT 5
    ";
    $recent_reservations = $conn->query($recent_reservations_query);

    // Get recent activity logs with error handling (limit to 5)
    $recent_activities_query = "
        SELECT a.*, u.username
        FROM activity_logs a
        JOIN users u ON a.user_id = u.user_id
        ORDER BY a.created_at DESC LIMIT 5
    ";
    $recent_activities = $conn->query($recent_activities_query);

    include '../includes/header.php';
    include '../includes/sidebar.php';
    ?>

    <div class="container-fluid" style="min-height: 100vh; position: relative; overflow-x: hidden;">
        <!-- Main Layout with Fixed Sidebar -->
        <div class="row">
            <!-- Scrollable Main Content - Right Side -->
            <div class="col-lg-9 main-content-scroll">
                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Pengguna
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $total_users; ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            Regular Users: <?php echo $user_count; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Hotel
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $hotel_count; ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            Kamar: <?php echo $room_count; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-hotel fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Reservasi
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $reservation_count; ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            Pending: <?php echo $pending_reservations; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-check fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Blog Posts
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $blog_count; ?>
                                        </div>
                                        <div class="text-xs text-muted">
                                            Artikel dipublikasikan
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-newspaper fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reservation Status Overview -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-chart-pie"></i> Status Reservasi
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="text-center">
                                            <span class="badge bg-warning fs-4 p-3 mb-2">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                            <h4 class="text-warning"><?php echo $pending_reservations; ?></h4>
                                            <p class="text-muted mb-0">Pending</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="text-center">
                                            <span class="badge bg-success fs-4 p-3 mb-2">
                                                <i class="fas fa-check"></i>
                                            </span>
                                            <h4 class="text-success"><?php echo $confirmed_reservations; ?></h4>
                                            <p class="text-muted mb-0">Confirmed</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="text-center">
                                            <span class="badge bg-danger fs-4 p-3 mb-2">
                                                <i class="fas fa-times"></i>
                                            </span>
                                            <h4 class="text-danger"><?php echo $cancelled_reservations; ?></h4>
                                            <p class="text-muted mb-0">Cancelled</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Reservations and Activities -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-calendar-check"></i> Reservasi Terbaru
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if ($recent_reservations->num_rows > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-borderless">
                                            <tbody>
                                                <?php while($reservation = $recent_reservations->fetch_assoc()): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-circle bg-primary text-white me-3">
                                                                    <?php echo strtoupper(substr($reservation['username'], 0, 1)); ?>
                                                                </div>
                                                                <div>
                                                                    <div class="fw-bold"><?php echo sanitize($reservation['username']); ?></div>
                                                                    <small class="text-muted"><?php echo $reservation['hotel_name']; ?></small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="badge bg-<?php
                                                                echo $reservation['booking_status'] == 'confirmed' ? 'success' :
                                                                    ($reservation['booking_status'] == 'pending' ? 'warning' : 'danger');
                                                            ?>">
                                                                <?php echo ucfirst($reservation['booking_status']); ?>
                                                            </span>
                                                            <br>
                                                            <small class="text-muted">
                                                                <?php echo formatTanggalIndo(date('Y-m-d', strtotime($reservation['created_at']))); ?>
                                                            </small>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada reservasi</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-history"></i> Aktivitas Terbaru
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if ($recent_activities->num_rows > 0): ?>
                                    <div class="timeline">
                                        <?php while($activity = $recent_activities->fetch_assoc()): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-marker bg-primary"></div>
                                                <div class="timeline-content">
                                                    <div class="fw-bold"><?php echo sanitize($activity['username']); ?></div>
                                                    <p class="mb-1"><?php echo sanitize($activity['description']); ?></p>
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock"></i>
                                                        <?php echo formatTanggalIndo(date('Y-m-d', strtotime($activity['created_at']))); ?>
                                                        <?php echo date('H:i', strtotime($activity['created_at'])); ?>
                                                    </small>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada aktivitas</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }
        .border-left-success {
            border-left: 0.25rem solid #1cc88a !important;
        }
        .border-left-info {
            border-left: 0.25rem solid #36b9cc !important;
        }
        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .text-primary {
            color: #5a5c69 !important;
        }

        .text-gray-800 {
            color: #5a5c69 !important;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -22px;
            top: 5px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .timeline-content {
            background: #f8f9fc;
            padding: 10px 15px;
            border-radius: 5px;
            border-left: 3px solid #4e73df;
        }

        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
        }

        /* Sticky Sidebar Styles */
        .sidebar-sticky {
            position: fixed;
            left: 0;
            top: 76px;
            width: 25%;
            z-index: 1000;
        }

        .sidebar-menu {
            background-color: #343a40;
            overflow-y: auto;
        }

        .main-content-scroll {
            margin-left: 25%;
            padding-left: 15px;
            padding-right: 0;
        }

        /* Custom scrollbar for sidebar */
        .sidebar-menu::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: #495057;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #6c757d;
            border-radius: 3px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: #adb5bd;
        }
    </style>