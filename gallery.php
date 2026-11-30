<?php
require_once 'includes/config.php';
$page_title = 'Gallery';
$images = mysqli_query($conn, "SELECT * FROM gallery ORDER BY created_at DESC");
require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h2><i class="fas fa-images"></i> Photo Gallery</h2>
        <p>Moments from our department events and activities</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>&rsaquo;</span> Gallery</div>
    </div>
</div>

<section class="section">
    <div class="container">
        <h2 class="section-title">Department <span>Gallery</span></h2>
        <div class="title-divider"></div>
        <div class="gallery-grid">
            <?php if (mysqli_num_rows($images) > 0):
                while ($img = mysqli_fetch_assoc($images)):
                    $src = 'uploads/gallery/' . $img['image_path'];
            ?>
            <div class="gallery-item">
                <img src="<?php echo htmlspecialchars($src); ?>" alt="<?php echo htmlspecialchars($img['title']); ?>" loading="lazy">
                <div class="gallery-overlay"><?php echo htmlspecialchars($img['title']); ?></div>
            </div>
            <?php endwhile;
            else: ?>
            <div class="gallery-empty">
                <i class="fas fa-image"></i>
                <p>No images have been uploaded yet. Check back soon!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
