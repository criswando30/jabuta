<!-- Footer -->
    <footer class="bg-dark text-light">
        <div class="container py-5 position-relative">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="text-gold mb-3">
                        <img src="<?php echo SITE_URL; ?>/assets/images/logo.png" alt="JABUTA Logo" style="height: 30px; margin-right: 10px;" onerror="this.style.display='none'">
                        JABUTA
                    </h5>
                    <p class="text-muted">
                        Sistem pemesanan hotel terpercaya di sekitar Danau Toba. 
                        Nikmati pengalaman menginap yang tak terlupakan dengan budaya Batak yang kaya.
                    </p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-gold mb-3">
                        <i class="fas fa-link"></i> Link Cepat
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/" class="text-muted text-decoration-none">
                                <i class="fas fa-angle-right"></i> Beranda
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/reservasi.php" class="text-muted text-decoration-none">
                                <i class="fas fa-angle-right"></i> Reservasi Hotel
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/blog.php" class="text-muted text-decoration-none">
                                <i class="fas fa-angle-right"></i> Blog & Tips
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/checkin.php" class="text-muted text-decoration-none">
                                <i class="fas fa-angle-right"></i> Check-in Online
                            </a>
                        </li>
                        <?php if (isLoggedIn() && isAdmin()): ?>
                            <li class="mb-2">
                                <a href="<?php echo SITE_URL; ?>/admin/manage_hotels.php" class="text-muted text-decoration-none">
                                    <i class="fas fa-angle-right"></i> Manage Hotels
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="<?php echo SITE_URL; ?>/admin/manage_rooms.php" class="text-muted text-decoration-none">
                                    <i class="fas fa-angle-right"></i> Manage Rooms
                                </a>
                            </li>
                            <li class="mb-2">
                                <a href="<?php echo SITE_URL; ?>/admin/manage_blog.php" class="text-muted text-decoration-none">
                                    <i class="fas fa-angle-right"></i> Manage Blog
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-gold mb-3">
                        <i class="fas fa-map-marker-alt"></i> Kontak Kami
                    </h5>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt text-danger"></i>
                            Jl. Danau Toba No. 123, Parapat, Sumatera Utara
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone text-success"></i>
                            <a href="tel:+6262512345" class="text-muted text-decoration-none">+62 625-12345</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope text-primary"></i>
                            <a href="mailto:info@jabuta.com" class="text-muted text-decoration-none">info@jabuta.com</a>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-clock text-warning"></i>
                            Senin - Minggu: 24 Jam
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="border-secondary my-4">
            
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0 text-muted">
                        &copy; <?php echo date('Y'); ?> JABUTA. Horas!
                        <span class="text-gold">Mauliate</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <style>
        .text-gold {
            color: var(--gorga-gold) !important;
        }

        footer {
            position: relative;
            overflow: hidden;
        }
        
        footer a:hover {
            color: var(--gorga-gold) !important;
            transition: all 0.3s;
        }
        
        .social-links a {
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            transform: translateY(-3px);
            color: var(--gorga-gold) !important;
        }
    </style>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Initialize DataTables with default configuration
        $(document).ready(function() {
            $('.datatable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "pageLength": 10,
                "order": [[0, 'desc']]
            });

            // Auto hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);
        });
    </script>
</body>
</html>