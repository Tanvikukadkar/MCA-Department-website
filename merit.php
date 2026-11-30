<?php
/* ============================================================
   FILE : merit.php
   WHERE: C:\xampp\htdocs\mca_dept\merit.php   (root folder)
   ============================================================ */
require_once 'includes/config.php';
$page_title = 'Merit Status';

// Available batches
$batches = [];
$br = mysqli_query($conn,"SELECT DISTINCT year_batch FROM merit_students ORDER BY year_batch DESC");
while ($b = mysqli_fetch_assoc($br)) $batches[] = $b['year_batch'];

$active_batch = isset($_GET['batch'])
    ? mysqli_real_escape_string($conn, $_GET['batch'])
    : ($batches[0] ?? '');

// Fetch grouped by semester
$merit_by_sem = [];
if ($active_batch) {
    $mr = mysqli_query($conn,"SELECT * FROM merit_students WHERE year_batch='$active_batch' ORDER BY semester ASC, rank_position ASC");
    while ($m = mysqli_fetch_assoc($mr)) $merit_by_sem[$m['semester']][] = $m;
}

$rank_meta = [
    1 => ['label'=>'First Rank',  'icon'=>'🥇', 'bg'=>'#fff8e1','border'=>'#f9a825','badge_bg'=>'#f9a825'],
    2 => ['label'=>'Second Rank', 'icon'=>'🥈', 'bg'=>'#f5f5f5','border'=>'#9e9e9e','badge_bg'=>'#757575'],
    3 => ['label'=>'Third Rank',  'icon'=>'🥉', 'bg'=>'#fff3e0','border'=>'#e07b20','badge_bg'=>'#e07b20'],
];
$sem_names = [1=>'Semester I',2=>'Semester II',3=>'Semester III',4=>'Semester IV'];

require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h2><i class="fas fa-trophy"></i> Merit Status — Top Performers</h2>
        <p>Celebrating the academic excellence of our outstanding students</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>&rsaquo;</span> Merit Status</div>
    </div>
</div>

<section class="section">
<div class="container">

    <!-- Year filter tabs -->
    <?php if (!empty($batches)): ?>
    <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:32px;align-items:center;">
        <span style="font-size:14px;font-weight:700;color:var(--text-mid);"><i class="fas fa-filter" style="color:var(--accent);margin-right:4px;"></i>Academic Year:</span>
        <?php foreach ($batches as $b):
            $active = ($b === $active_batch);
        ?>
        <a href="merit.php?batch=<?php echo urlencode($b); ?>"
           style="padding:9px 22px;border-radius:8px;font-size:14px;font-weight:700;text-decoration:none;
                  border:2px solid <?php echo $active?'var(--primary)':'var(--border)'; ?>;
                  background:<?php echo $active?'var(--primary)':'var(--bg-white)'; ?>;
                  color:<?php echo $active?'white':'var(--text-mid)'; ?>;transition:all .2s;">
            <?php echo htmlspecialchars($b); ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if (empty($merit_by_sem)): ?>
    <div style="text-align:center;padding:70px 20px;color:var(--text-light);">
        <i class="fas fa-trophy" style="font-size:52px;display:block;margin-bottom:16px;opacity:.3;"></i>
        <p style="font-size:16px;">No merit data available yet.</p>
    </div>
    <?php else: ?>

    <?php foreach ($merit_by_sem as $sem => $students): ?>
    <div style="margin-bottom:48px;">

        <!-- Semester heading -->
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:22px;">
            <div style="background:var(--primary);color:white;border-radius:8px;padding:10px 22px;font-size:15px;font-weight:700;font-family:var(--font-heading);white-space:nowrap;">
                <i class="fas fa-layer-group"></i>&nbsp;<?php echo $sem_names[$sem]??"Semester $sem"; ?>
            </div>
            <div style="flex:1;height:2px;background:var(--border);border-radius:1px;"></div>
            <span style="font-size:13px;color:var(--text-light);font-weight:600;white-space:nowrap;">
                Batch: <strong style="color:var(--primary);"><?php echo htmlspecialchars($active_batch); ?></strong>
            </span>
        </div>

        <!-- Cards -->
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:20px;">
        <?php foreach ($students as $s):
            $rm = $rank_meta[$s['rank_position']] ?? $rank_meta[3];
        ?>
        <div style="background:<?php echo $rm['bg']; ?>;border:2px solid <?php echo $rm['border']; ?>;border-radius:12px;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;"
             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 28px rgba(0,0,0,.13)'"
             onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">

            <!-- Rank banner -->
            <div style="background:<?php echo $rm['badge_bg']; ?>;color:white;padding:10px 18px;display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:16px;font-weight:700;">
                    <?php echo $rm['icon'].' '.$rm['label']; ?>
                </span>
                <span style="font-size:12px;background:rgba(0,0,0,.15);padding:3px 10px;border-radius:20px;">
                    Sem <?php echo $sem; ?>
                </span>
            </div>

            <!-- Body -->
            <div style="padding:18px;display:flex;gap:14px;align-items:flex-start;">
                <!-- Photo -->
                <?php if ($s['photo'] && file_exists('images/merit/'.$s['photo'])): ?>
                <img src="images/merit/<?php echo htmlspecialchars($s['photo']); ?>"
                     style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:3px solid <?php echo $rm['border']; ?>;flex-shrink:0;">
                <?php else: ?>
                <div style="width:64px;height:64px;border-radius:50%;background:<?php echo $rm['badge_bg']; ?>;display:flex;align-items:center;justify-content:center;font-size:26px;color:white;flex-shrink:0;">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <?php endif; ?>

                <!-- Info -->
                <div style="flex:1;">
                    <h4 style="font-size:16px;color:var(--primary);margin-bottom:4px;line-height:1.3;">
                        <?php echo htmlspecialchars($s['student_name']); ?>
                    </h4>
                    <?php if ($s['roll_number']): ?>
                    <p style="font-size:12px;color:var(--text-light);margin-bottom:8px;">
                        <i class="fas fa-id-card" style="margin-right:3px;"></i><?php echo htmlspecialchars($s['roll_number']); ?>
                    </p>
                    <?php endif; ?>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:4px;">
                        <?php if ($s['percentage']): ?>
                        <span style="background:var(--primary);color:white;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">
                            <?php echo number_format($s['percentage'],2); ?>%
                        </span>
                        <?php endif; ?>
                        <?php if ($s['sgpa']): ?>
                        <span style="background:var(--accent);color:white;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700;">
                            SGPA: <?php echo number_format($s['sgpa'],2); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

</div>
</section>

<?php require_once 'includes/footer.php'; ?>
