<?php
require_once 'includes/config.php';
$page_title = 'Faculty';

$hod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM faculty WHERE is_hod=1 LIMIT 1"));
$faculty = mysqli_query($conn, "SELECT * FROM faculty WHERE is_hod=0 ORDER BY sort_order ASC");

require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h2><i class="fas fa-chalkboard-teacher"></i> Our Faculty</h2>
        <p>Meet our dedicated team of educators and researchers</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>&rsaquo;</span> Faculty</div>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- HOD -->
        <?php if ($hod): ?>
        <h2 class="section-title">Head of <span>Department</span></h2>
        <div class="title-divider"></div>
        <div style="display:flex;justify-content:center;margin-bottom:50px;">
            <div class="faculty-card hod" style="max-width:280px;width:100%;">
                <?php if ($hod['photo'] && $hod['photo'] !== 'default.png' && file_exists('images/faculty/' . $hod['photo'])): ?>
                    <img src="images/faculty/<?php echo htmlspecialchars($hod['photo']); ?>" alt="<?php echo htmlspecialchars($hod['name']); ?>" class="faculty-photo">
                <?php else: ?>
                    <div class="faculty-photo-placeholder"><i class="fas fa-user-tie"></i></div>
                <?php endif; ?>
                <div class="faculty-info">
                    <div class="hod-badge"><i class="fas fa-star"></i> Head of Department</div>
                    <h4><?php echo htmlspecialchars($hod['name']); ?></h4>
                    <div class="desig"><?php echo htmlspecialchars($hod['designation']); ?></div>
                    <div class="qual"><?php echo htmlspecialchars($hod['qualification']); ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Faculty Members -->
        <h2 class="section-title">Faculty <span>Members</span></h2>
        <div class="title-divider"></div>
        <div class="faculty-grid">
            <?php while ($f = mysqli_fetch_assoc($faculty)): ?>
            <div class="faculty-card">
                <?php if ($f['photo'] && $f['photo'] !== 'default.png' && file_exists('images/faculty/' . $f['photo'])): ?>
                    <img src="images/faculty/<?php echo htmlspecialchars($f['photo']); ?>" alt="<?php echo htmlspecialchars($f['name']); ?>" class="faculty-photo">
                <?php else: ?>
                    <div class="faculty-photo-placeholder"><i class="fas fa-user"></i></div>
                <?php endif; ?>
                <div class="faculty-info">
                    <h4><?php echo htmlspecialchars($f['name']); ?></h4>
                    <div class="desig"><?php echo htmlspecialchars($f['designation']); ?></div>
                    <div class="qual"><?php echo htmlspecialchars($f['qualification']); ?></div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
