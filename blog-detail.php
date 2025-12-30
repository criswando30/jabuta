<?php
require_once 'config/config.php';

// Get slug from URL
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (empty($slug)) {
    header("Location: blog.php");
    exit();
}

// Fetch blog post
$stmt = $conn->prepare("SELECT bp.*, u.full_name as author_name FROM blog_posts bp JOIN users u ON bp.author_id = u.user_id WHERE bp.slug = ? AND bp.is_published = 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // Post not found
    $page_title = 'Artikel Tidak Ditemukan';
    include 'includes/header.php';
    ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <i class="fas fa-newspaper fa-5x mb-4 text-muted"></i>
                <h2>Artikel Tidak Ditemukan</h2>
                <p class="text-muted mb-4">Artikel yang Anda cari tidak tersedia atau telah dihapus.</p>
                <a href="blog.php" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Blog
                </a>
            </div>
        </div>
    </div>
    <?php
    include 'includes/footer.php';
    exit();
}

$post = $result->fetch_assoc();

// Increment view count
$update_stmt = $conn->prepare("UPDATE blog_posts SET views = views + 1 WHERE post_id = ?");
$update_stmt->bind_param("i", $post['post_id']);
$update_stmt->execute();

// Get post count by category
$categories_query = "
    SELECT category, COUNT(*) as count
    FROM blog_posts
    WHERE is_published = 1
    GROUP BY category
";
$categories_result = $conn->query($categories_query);

// Get recent posts (excluding current post)
$recent_posts_query = "
    SELECT post_id, title, slug, image, created_at
    FROM blog_posts
    WHERE is_published = 1 AND post_id != ?
    ORDER BY created_at DESC
    LIMIT 5
";
$recent_stmt = $conn->prepare($recent_posts_query);
$recent_stmt->bind_param("i", $post['post_id']);
$recent_stmt->execute();
$recent_posts_result = $recent_stmt->get_result();

$page_title = $post['title'];

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="blog-detail-hero py-5 text-white" style="background: linear-gradient(135deg, var(--gorga-black) 0%, var(--gorga-red) 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="blog.php" class="text-white-50">Blog</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $post['title']; ?></li>
                    </ol>
                </nav>
                <h1 class="display-4 fw-bold mb-3"><?php echo $post['title']; ?></h1>
                <div class="d-flex align-items-center text-white-50 mb-3">
                    <i class="fas fa-calendar me-2"></i>
                    <span><?php echo formatTanggalIndo(date('Y-m-d', strtotime($post['created_at']))); ?></span>
                    <span class="mx-3">•</span>
                    <i class="fas fa-user me-2"></i>
                    <span><?php echo $post['author_name']; ?></span>
                    <span class="mx-3">•</span>
                    <i class="fas fa-eye me-2"></i>
                    <span><?php echo $post['views'] + 1; ?> views</span>
                </div>
                <span class="badge bg-light text-dark fs-6 px-3 py-2">
                    <i class="fas fa-tag"></i> <?php echo ucfirst($post['category']); ?>
                </span>
            </div>
            <div class="col-lg-4 text-center">
                <img src="<?php echo UPLOAD_URL . 'blog/' . $post['image']; ?>"
                     class="img-fluid rounded shadow"
                     alt="<?php echo $post['title']; ?>"
                     style="max-height: 300px; object-fit: cover;"
                     onerror="this.src='assets/images/blog-placeholder.jpg'">
            </div>
        </div>
    </div>
</div>

<!-- Content Section -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Article Content -->
            <article class="blog-content">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <?php echo $post['content']; ?>
                    </div>
                </div>
            </article>

            <!-- Share Section -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-share-alt"></i> Bagikan Artikel Ini
                    </h5>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/blog-detail.php?slug=' . $post['slug']); ?>"
                           target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/blog-detail.php?slug=' . $post['slug']); ?>&text=<?php echo urlencode($post['title']); ?>"
                           target="_blank" class="btn btn-outline-info btn-sm">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($post['title'] . ' - ' . SITE_URL . '/blog-detail.php?slug=' . $post['slug']); ?>"
                           target="_blank" class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="mt-4">
                <a href="blog.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Blog
                </a>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Categories -->
            <div class="card shadow-sm mb-4">
                <div class="card-header text-white" style="background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%);">
                    <h6 class="mb-0">
                        <i class="fas fa-filter"></i> Kategori
                    </h6>
                </div>
                <div class="list-group list-group-flush">
                    <a href="blog.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-th-large"></i> Semua Artikel
                    </a>
                    <?php while($cat = $categories_result->fetch_assoc()): ?>
                    <a href="blog.php?category=<?php echo $cat['category']; ?>"
                       class="list-group-item list-group-item-action">
                        <i class="fas fa-tag"></i> <?php echo ucfirst($cat['category']); ?>
                        <span class="badge bg-secondary float-end"><?php echo $cat['count']; ?></span>
                    </a>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="card shadow-sm mb-4">
                <div class="card-header text-white" style="background: linear-gradient(135deg, var(--gorga-red) 0%, #8B1428 100%);">
                    <h6 class="mb-0">
                        <i class="fas fa-clock"></i> Artikel Terbaru
                    </h6>
                </div>
                <div class="card-body p-0">
                    <?php if ($recent_posts_result->num_rows > 0): ?>
                        <?php while($recent_post = $recent_posts_result->fetch_assoc()): ?>
                        <div class="p-3 border-bottom">
                            <div class="d-flex">
                                <img src="<?php echo UPLOAD_URL . 'blog/' . $recent_post['image']; ?>"
                                     class="me-3 rounded"
                                     style="width: 60px; height: 60px; object-fit: cover;"
                                     alt="<?php echo $recent_post['title']; ?>"
                                     onerror="this.src='assets/images/blog-placeholder.jpg'">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <a href="blog-detail.php?slug=<?php echo $recent_post['slug']; ?>"
                                           class="text-decoration-none text-dark small fw-bold">
                                            <?php echo substr($recent_post['title'], 0, 50); ?><?php echo strlen($recent_post['title']) > 50 ? '...' : ''; ?>
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i>
                                        <?php echo formatTanggalIndo(date('Y-m-d', strtotime($recent_post['created_at']))); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="p-3 text-center text-muted">
                            <small>Belum ada artikel lainnya</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- About Blog -->
            <div class="card shadow-sm">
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
.blog-detail-hero {
    min-height: 400px;
    display: flex;
    align-items: center;
}

.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
}

.blog-content h2, .blog-content h3, .blog-content h4 {
    color: var(--gorga-black);
    margin-top: 30px;
    margin-bottom: 15px;
}

.blog-content p {
    line-height: 1.8;
    margin-bottom: 20px;
}

.blog-content ul, .blog-content ol {
    margin-bottom: 20px;
    padding-left: 30px;
}

.blog-content blockquote {
    border-left: 4px solid var(--gorga-red);
    padding-left: 20px;
    margin: 30px 0;
    font-style: italic;
    color: #666;
}
</style>

<?php include 'includes/footer.php'; ?>
