<?php
require_once 'config/config.php';

$page_title = 'Beranda';

// Get featured hotels
$hotels_query = "SELECT * FROM hotels WHERE is_active = 1 ORDER BY rating DESC LIMIT 3";
$hotels_result = $conn->query($hotels_query);

// Get latest blog posts
$blog_query = "SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY created_at DESC LIMIT 3";
$blog_result = $conn->query($blog_query);

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section position-relative" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('assets/images/danau-toba-hero.jpg') center/cover; height: 600px;">
    <div class="container h-100 position-relative">
        <div class="row h-100 align-items-center">
            <div class="col-lg-8 text-white">
                <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">
                    Selamat Datang di <span style="color: var(--gorga-gold);">JABUTA</span>
                </h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="100">
                    Jelajahi keindahan Danau Toba dengan akomodasi terbaik.
                    Temukan pengalaman menginap yang tak terlupakan di sekitar danau vulkanik terbesar di dunia.
                </p>
                <div data-aos="fade-up" data-aos-delay="200">
                    <a href="reservasi.php" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-calendar-check"></i> Pesan Sekarang
                    </a>
                    <a href="blog.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-book-open"></i> Panduan Wisata
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Booking Section -->
<section class="py-5 bg-white shadow-sm" style="margin-top: -50px; position: relative; z-index: 10;">
    <div class="container">
        <div class="card border-0 shadow-lg">
            <div class="card-body p-4">
                <h4 class="mb-4 text-center">
                    <i class="fas fa-search"></i> Cek Ketersediaan Hotel
                </h4>
                <form action="reservasi.php" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-calendar"></i> Check-in</label>
                        <input type="date" class="form-control" name="check_in" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-calendar"></i> Check-out</label>
                        <input type="date" class="form-control" name="check_out" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fas fa-user"></i> Dewasa</label>
                        <input type="number" class="form-control" name="adults" value="1" min="1" max="10" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fas fa-child"></i> Anak</label>
                        <input type="number" class="form-control" name="children" value="0" min="0" max="10">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Mengapa Memilih <span style="color: var(--gorga-red);">JABUTA</span>?</h2>
            <p class="text-muted">Kemudahan dan kenyamanan dalam satu platform</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4 hover-card">
                    <div class="card-body">
                        <div class="mb-3" style="font-size: 3rem; color: var(--gorga-red);">
                            <i class="fas fa-hotel"></i>
                        </div>
                        <h5 class="card-title fw-bold">Hotel Pilihan</h5>
                        <p class="card-text text-muted">
                            Berbagai pilihan hotel berkualitas di sekitar Danau Toba dengan harga terbaik
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4 hover-card">
                    <div class="card-body">
                        <div class="mb-3" style="font-size: 3rem; color: var(--gorga-gold);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5 class="card-title fw-bold">Booking Mudah</h5>
                        <p class="card-text text-muted">
                            Proses pemesanan yang cepat dan mudah, hanya dalam beberapa klik
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4 hover-card">
                    <div class="card-body">
                        <div class="mb-3" style="font-size: 3rem; color: var(--gorga-red);">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5 class="card-title fw-bold">Layanan 24/7</h5>
                        <p class="card-text text-muted">
                            Customer service siap membantu Anda kapan saja, 24 jam sehari
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Hotels Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Hotel <span style="color: var(--gorga-gold);">Terpopuler</span></h2>
            <p class="text-muted">Pilihan akomodasi terbaik di sekitar Danau Toba</p>
        </div>
        <div class="row g-4">
            <?php
            $hotel_count = 0;
            while($hotel = $hotels_result->fetch_assoc()):
                $hotel_count++;
            ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="position-relative">
                        <img src="<?php echo UPLOAD_URL . 'hotels/' . (!empty($hotel['image']) ? $hotel['image'] : 'default-hotel.jpg'); ?>"
                             class="card-img-top"
                             alt="<?php echo $hotel['hotel_name']; ?>"
                             style="height: 250px; object-fit: cover;">
                            <span class="badge bg-warning position-absolute top-0 end-0 m-3">
                                <i class="fas fa-star"></i> <?php echo $hotel['rating']; ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo $hotel['hotel_name']; ?></h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt text-danger"></i> 
                                <?php echo substr($hotel['address'], 0, 50); ?>...
                            </p>
                            <p class="card-text text-muted">
                                <?php echo substr($hotel['description'], 0, 100); ?>...
                            </p>
                            <div class="mb-3">
                                <?php 
                                $facilities = explode(', ', $hotel['facilities']);
                                foreach(array_slice($facilities, 0, 3) as $facility): 
                                ?>
                                    <span class="badge bg-light text-dark me-1">
                                        <i class="fas fa-check text-success"></i> <?php echo $facility; ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                            <a href="reservasi.php?hotel_id=<?php echo $hotel['hotel_id']; ?>" class="btn btn-primary w-100">
                                <i class="fas fa-calendar-check"></i> Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
            <!-- Debug: Total hotels displayed: <?php echo $hotel_count; ?> -->
        </div>
        <div class="text-center mt-4">
            <a href="reservasi.php" class="btn btn-primary">
                Lihat Semua Hotel <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- How to Book Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara <span style="color: var(--gorga-red);">Reservasi</span></h2>
            <p class="text-muted">Booking hotel jadi lebih mudah</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="step-number mb-3">1</div>
                <i class="fas fa-search fa-3x mb-3" style="color: var(--gorga-gold);"></i>
                <h5 class="fw-bold">Cari Hotel</h5>
                <p class="text-muted">Pilih hotel sesuai kebutuhan Anda</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="step-number mb-3">2</div>
                <i class="fas fa-calendar-check fa-3x mb-3" style="color: var(--gorga-gold);"></i>
                <h5 class="fw-bold">Pilih Tanggal</h5>
                <p class="text-muted">Tentukan tanggal check-in dan check-out</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="step-number mb-3">3</div>
                <i class="fas fa-credit-card fa-3x mb-3" style="color: var(--gorga-gold);"></i>
                <h5 class="fw-bold">Bayar</h5>
                <p class="text-muted">Lakukan pembayaran dengan aman</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="step-number mb-3">4</div>
                <i class="fas fa-thumbs-up fa-3x mb-3" style="color: var(--gorga-gold);"></i>
                <h5 class="fw-bold">Selesai</h5>
                <p class="text-muted">Dapatkan konfirmasi booking Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- Latest Blog Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Blog & <span style="color: var(--gorga-gold);">Tips Wisata</span></h2>
            <p class="text-muted">Informasi dan panduan berwisata ke Danau Toba</p>
        </div>
        <div class="row g-4">
            <?php while($post = $blog_result->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="position-relative">
                            <img src="<?php echo UPLOAD_URL . 'blog/' . $post['image']; ?>"
                                 class="card-img-top"
                                 alt="<?php echo $post['title']; ?>"
                                 style="height: 200px; object-fit: cover;">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold mb-3">
                                <a href="blog-detail.php?slug=<?php echo $post['slug']; ?>"
                                   class="text-decoration-none text-dark">
                                    <?php echo $post['title']; ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo substr($post['excerpt'], 0, 120); ?>...
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                                    <span>
                                        <i class="fas fa-calendar"></i>
                                        <?php echo formatTanggalIndo(date('Y-m-d', strtotime($post['created_at']))); ?>
                                    </span>
                                    <span>
                                        <i class="fas fa-eye"></i> <?php echo $post['views']; ?> views
                                    </span>
                                </div>
                                <a href="blog-detail.php?slug=<?php echo $post['slug']; ?>"
                                   class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-book-open"></i> Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="blog.php" class="btn btn-primary btn-lg">
                <i class="fas fa-newspaper"></i> Lihat Semua Artikel
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, var(--gorga-black) 0%, #2d2d2d 100%);">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Siap Menjelajahi Danau Toba?</h2>
        <p class="lead mb-4">Pesan hotel Anda sekarang dan nikmati pengalaman tak terlupakan!</p>
        <a href="reservasi.php" class="btn btn-light btn-lg">
            <i class="fas fa-calendar-check"></i> Mulai Reservasi
        </a>
    </div>
</section>

<style>
    .hover-card {
        transition: all 0.3s;
    }
    
    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
    }
    
    .step-number {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--gorga-red), #8B1428);
        color: white;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
    }
</style>

<?php include 'includes/footer.php'; ?>