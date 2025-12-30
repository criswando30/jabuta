<?php
require_once '../config/config.php';
requireLogin();
requireAdmin();

$page_title = 'Manajemen Blog';

// Handle delete post
if (isset($_GET['delete'])) {
    $post_id = (int)$_GET['delete'];
    
    $stmt = $conn->prepare("DELETE FROM blog_posts WHERE post_id = ?");
    $stmt->bind_param("i", $post_id);
    
    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'delete_blog', "Menghapus artikel blog ID: $post_id", getClientIP());
        $_SESSION['success_message'] = 'Artikel berhasil dihapus';
    } else {
        $_SESSION['error_message'] = 'Gagal menghapus artikel';
    }
    $stmt->close();
    
    header("Location: manage_blog.php");
    exit();
}

// Handle add/edit post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    $title = sanitize($_POST['title']);
    $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9\s-]/', '', $title)));
    $content = $_POST['content']; // Don't sanitize content, allow HTML
    $excerpt = sanitize($_POST['excerpt']);
    $category = sanitize($_POST['category']);
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    // Handle image upload
    $image_filename = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image'], 'blog');
        if ($upload_result['success']) {
            $image_filename = $upload_result['filename'];
        }
    }
    
    if ($post_id > 0) {
        // Update post
        if ($image_filename) {
            $stmt = $conn->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, image = ?, category = ?, is_published = ? WHERE post_id = ?");
            $stmt->bind_param("ssssssii", $title, $slug, $content, $excerpt, $image_filename, $category, $is_published, $post_id);
        } else {
            $stmt = $conn->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, category = ?, is_published = ? WHERE post_id = ?");
            $stmt->bind_param("sssssii", $title, $slug, $content, $excerpt, $category, $is_published, $post_id);
        }
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'update_blog', "Update artikel blog ID: $post_id", getClientIP());
            $_SESSION['success_message'] = 'Artikel berhasil diupdate';
        }
    } else {
        // Add new post
        $image_filename = $image_filename ?: 'default-blog.jpg';
        $stmt = $conn->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, image, author_id, category, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssissi", $title, $slug, $content, $excerpt, $image_filename, $_SESSION['user_id'], $category, $is_published);
        
        if ($stmt->execute()) {
            logActivity($conn, $_SESSION['user_id'], 'create_blog', "Menambah artikel blog: $title", getClientIP());
            $_SESSION['success_message'] = 'Artikel berhasil ditambahkan';
        }
    }
    $stmt->close();
    
    header("Location: manage_blog.php");
    exit();
}

// Get all posts
$posts_query = "
    SELECT bp.*, u.full_name as author_name
    FROM blog_posts bp
    JOIN users u ON bp.author_id = u.user_id
    ORDER BY bp.created_at DESC
";
$posts_result = $conn->query($posts_query);

include '../includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-newspaper"></i> Manajemen Blog
            </h2>
            <p class="text-muted mb-0">Kelola artikel blog dan konten</p>
        </div>
        <div>
            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postModal" onclick="resetForm()">
                <i class="fas fa-plus"></i> Tambah Artikel
            </button>
        </div>
    </div>
    
    <div class="row">
        <?php while($post = $posts_result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="position-relative">
                        <img src="<?php echo UPLOAD_URL . 'blog/' . $post['image']; ?>"
                             class="card-img-top"
                             style="height: 200px; object-fit: cover;"
                             alt="<?php echo $post['title']; ?>"
                             onerror="this.src='../assets/images/blog-placeholder.jpg'">
                        <?php if ($post['is_published']): ?>
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">Published</span>
                        <?php else: ?>
                            <span class="badge bg-warning position-absolute top-0 start-0 m-2">Draft</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo ucfirst($post['category']); ?></span>
                        <h5 class="card-title fw-bold"><?php echo substr($post['title'], 0, 60); ?><?php if (strlen($post['title']) > 60) echo '...'; ?></h5>
                        <p class="card-text small text-muted">
                            <?php echo substr($post['excerpt'], 0, 100); ?><?php if (strlen($post['excerpt']) > 100) echo '...'; ?>
                        </p>

                        <div class="mb-2">
                            <small><i class="fas fa-user"></i> <?php echo $post['author_name']; ?></small><br>
                            <small><i class="fas fa-eye"></i> <?php echo $post['views']; ?> views</small><br>
                            <small><i class="fas fa-calendar"></i> <?php echo date('d/m/Y', strtotime($post['created_at'])); ?></small>
                        </div>

                        <div class="d-grid gap-2">
                            <a href="../blog-detail.php?slug=<?php echo $post['slug']; ?>"
                               target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Lihat Artikel
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-warning"
                                        onclick='editPost(<?php echo json_encode($post); ?>)'>
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="?delete=<?php echo $post['post_id']; ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus artikel ini?')">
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

<!-- Post Modal -->
<div class="modal fade" id="postModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-newspaper"></i> Tambah Artikel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="post_id" id="post_id">
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Judul Artikel *</label>
                                <input type="text" class="form-control" name="title" id="title" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ringkasan (Excerpt) *</label>
                                <textarea class="form-control" name="excerpt" id="excerpt" rows="2" required></textarea>
                                <small class="text-muted">Ringkasan singkat yang akan tampil di daftar artikel</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Konten Artikel *</label>
                                <textarea class="form-control" name="content" id="content" rows="15" required></textarea>
                                <small class="text-muted">Tulis konten artikel lengkap di sini</small>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Kategori *</label>
                                <select class="form-select" name="category" id="category" required>
                                    <option value="tips">Tips</option>
                                    <option value="info">Info</option>
                                    <option value="promo">Promo</option>
                                    <option value="destinasi">Destinasi</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Gambar Featured</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <small class="text-muted">Maksimal 5MB</small>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" name="is_published" id="is_published" checked>
                                <label class="form-check-label" for="is_published">
                                    <strong>Publikasikan Artikel</strong>
                                </label>
                                <div class="text-muted small">Artikel yang dipublikasi akan tampil di website</div>
                            </div>
                            
                            <div class="alert alert-info">
                                <h6>Tips Menulis:</h6>
                                <ul class="small mb-0">
                                    <li>Gunakan judul yang menarik</li>
                                    <li>Tulis ringkasan yang jelas</li>
                                    <li>Bagi konten dengan paragraf</li>
                                    <li>Gunakan gambar berkualitas</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Artikel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-newspaper"></i> Tambah Artikel';
    document.getElementById('post_id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('excerpt').value = '';
    document.getElementById('content').value = '';
    document.getElementById('category').value = 'tips';
    document.getElementById('is_published').checked = true;
}

function editPost(post) {
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Artikel';
    document.getElementById('post_id').value = post.post_id;
    document.getElementById('title').value = post.title;
    document.getElementById('excerpt').value = post.excerpt;
    document.getElementById('content').value = post.content;
    document.getElementById('category').value = post.category;
    document.getElementById('is_published').checked = post.is_published == 1;
    
    var modal = new bootstrap.Modal(document.getElementById('postModal'));
    modal.show();
}
</script>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
