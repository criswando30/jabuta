<?php
require_once 'config/config.php';

$page_title = 'Blog & Tips Wisata';

// Get category filter
$category = isset($_GET['category']) ? sanitize($_GET['category']) : '';

// Build query
$query = "SELECT * FROM blog_posts WHERE is_published = 1";
if ($category) {
    $query .= " AND category = '$category'";
}
$query .= " ORDER BY created_at DESC";

$posts_result = $conn->query($query);

// Get post count by category
$categories_query = "
    SELECT category, COUNT(*) as count 
    FROM blog_posts 
    WHERE is_published = 1 
    GROUP BY category
";
$categories_result = $conn->query($categories_query);

include 'includes/header.php';
?>

<div class="blog-header py-5 text-white" style="background: linear-gradient(135deg, var(--gorga-black) 0%, var(--gorga-red) 100%);">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="fas fa-newspaper"></i> Blog & Tips Wisata
        </h1>
        <p class="lead">
            Panduan lengkap wisata Danau Toba, tips hemat, dan informasi menarik lainnya
        </p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-header text-white" style="background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%);">
                    <h6 class="mb-0">
                        <i class="fas fa-filter"></i> Kategori
                    </h6>
                </div>
                <div class="list-group list-group-flush">
                    <a href="blog.php" class="list-group-item list-group-item-action <?php echo !$category ? 'active' : ''; ?>" <?php if (!$category): ?>style="background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%); color: white;"<?php endif; ?>>
                        <i class="fas fa-th-large"></i> Semua Artikel
                    </a>
                    <?php while($cat = $categories_result->fetch_assoc()): ?>
                    <a href="blog.php?category=<?php echo $cat['category']; ?>"
                       class="list-group-item list-group-item-action <?php echo $category == $cat['category'] ? 'active' : ''; ?>"
                       <?php if ($category == $cat['category']): ?>style="background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%); color: white;"<?php endif; ?>>
                        <i class="fas fa-tag"></i> <?php echo ucfirst($cat['category']); ?>
                        <span class="badge bg-secondary float-end"><?php echo $cat['count']; ?></span>
                    </a>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-info-circle"></i> Tentang Blog Ini
                    </h6>
                    <p class="small text-muted">
                        Blog JABUTA menyajikan informasi terkini seputar wisata Danau Toba,
                        tips perjalanan, dan panduan lengkap untuk liburan Anda.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Blog Posts -->
        <div class="col-lg-9">
            <?php if ($category): ?>
                <div class="alert alert-info mb-4">
                    <i class="fas fa-filter"></i> Menampilkan artikel kategori: <strong><?php echo ucfirst($category); ?></strong>
                    <a href="blog.php" class="float-end">Lihat Semua</a>
                </div>
            <?php endif; ?>
            
            <?php if ($posts_result->num_rows > 0): ?>
                <div class="row">
                    <?php while($post = $posts_result->fetch_assoc()): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 shadow-sm border-0 hover-card">
                                <div class="position-relative">
                                    <img src="<?php echo UPLOAD_URL . 'blog/' . $post['image']; ?>"
                                         class="card-img-top"
                                         style="height: 250px; object-fit: cover;"
                                         alt="<?php echo $post['title']; ?>"
                                         onerror="this.style.display='none'; this.parentElement.style.background='#f8f9fa'; this.parentElement.style.display='flex'; this.parentElement.style.alignItems='center'; this.parentElement.style.justifyContent='center'; this.parentElement.innerHTML='<i class=\"fas fa-newspaper fa-3x text-muted\"></i>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">
                                        <a href="blog-detail.php?slug=<?php echo $post['slug']; ?>"
                                           class="text-decoration-none text-dark">
                                            <?php echo $post['title']; ?>
                                        </a>
                                    </h5>
                                    <p class="card-text">
                                        <?php echo substr($post['excerpt'], 0, 150); ?>...
                                    </p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center small mb-3">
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
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-4x mb-3 text-muted"></i>
                    <h4>Belum Ada Artikel</h4>
                    <p class="text-muted">Artikel untuk kategori ini belum tersedia.</p>
                    <a href="blog.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Lihat Semua Artikel
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- CTA Section -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%);">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">Siap Berlibur ke Danau Toba?</h3>
        <p class="lead mb-4">Pesan hotel sekarang dan dapatkan pengalaman tak terlupakan!</p>
        <a href="reservasi.php" class="btn btn-light btn-lg">
            <i class="fas fa-hotel"></i> Lihat Hotel Tersedia
        </a>
    </div>
</section>

<style>
.hover-card {
    transition: all 0.3s;
    cursor: pointer;
}

.hover-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
}
</style>

<?php include 'includes/footer.php'; ?>