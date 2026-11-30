<?php
/* ============================================================
   FILE : placement.php
   WHERE: C:\xampp\htdocs\mca_dept\placement.php   (root folder)
   ============================================================ */
require_once 'includes/config.php';
$page_title = 'Placements';

// Batches
$batches = [];
$br = mysqli_query($conn,"SELECT DISTINCT year_batch FROM placements ORDER BY year_batch DESC");
while ($b = mysqli_fetch_assoc($br)) $batches[] = $b['year_batch'];

$active_batch = isset($_GET['batch'])
    ? mysqli_real_escape_string($conn,$_GET['batch'])
    : ($batches[0] ?? '');

$active_type = isset($_GET['type'])
    ? mysqli_real_escape_string($conn,$_GET['type'])
    : 'All';

// Build WHERE
$where = "WHERE 1";
if ($active_batch) $where .= " AND year_batch='$active_batch'";
if ($active_type !== 'All') $where .= " AND placement_type='$active_type'";

$placements = mysqli_query($conn,"SELECT * FROM placements $where ORDER BY sort_order ASC, package_lpa DESC");

// Stats for active batch
$stats = ['total'=>0,'highest'=>null,'average'=>null];
$campus_count = 0;
if ($active_batch) {
    $sr = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t, MAX(package_lpa) as h, AVG(package_lpa) as a FROM placements WHERE year_batch='$active_batch'"));
    $stats = ['total'=>$sr['t'],'highest'=>$sr['h'],'average'=>$sr['a']];
    $campus_count = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM placements WHERE year_batch='$active_batch' AND placement_type='Campus'"))[0];
}

$type_color = [
    'Campus'     => ['bg'=>'#e8f0fe','color'=>'#1a3a6b'],
    'Off-Campus' => ['bg'=>'#e8f5e9','color'=>'#2e7d32'],
    'Internship' => ['bg'=>'#fff3e0','color'=>'#e07b20'],
];

require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h2><i class="fas fa-briefcase"></i> Placement Records</h2>
        <p>Our students placed in leading companies across India</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>&rsaquo;</span> Placements</div>
    </div>
</div>

<section class="section">
<div class="container">

    <!-- Stats -->
    <?php if ($stats['total'] > 0): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:16px;margin-bottom:30px;">
        <?php
        $stat_blocks = [
            ['val'=>$stats['total'],          'label'=>'Total Placed',       'bg'=>'var(--primary)','color'=>'white'],
            ['val'=>$stats['highest']
                 ? '₹'.number_format($stats['highest'],2).' LPA'
                 : '—',                       'label'=>'Highest Package',    'bg'=>'var(--accent)', 'color'=>'white'],
            ['val'=>$stats['average']
                 ? '₹'.number_format($stats['average'],2).' LPA'
                 : '—',                       'label'=>'Avg Package',        'bg'=>'var(--bg-white)','color'=>'var(--primary)'],
            ['val'=>$campus_count,            'label'=>'Campus Placements',  'bg'=>'var(--bg-white)','color'=>'#2e7d32'],
        ];
        foreach ($stat_blocks as $sb):
        ?>
        <div style="background:<?php echo $sb['bg']; ?>;color:<?php echo $sb['color']; ?>;border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center;box-shadow:var(--shadow-sm);">
            <div style="font-size:26px;font-weight:700;line-height:1;"><?php echo $sb['val']; ?></div>
            <div style="font-size:13px;opacity:.85;margin-top:5px;"><?php echo $sb['label']; ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Filters -->
    <div style="display:flex;flex-wrap:wrap;gap:14px;align-items:center;margin-bottom:26px;">
        <?php if (!empty($batches)): ?>
        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <span style="font-size:13px;font-weight:700;color:var(--text-mid);"><i class="fas fa-calendar" style="color:var(--accent);margin-right:4px;"></i>Year:</span>
            <?php foreach ($batches as $b):
                $a = ($b === $active_batch);
            ?>
            <a href="placement.php?batch=<?php echo urlencode($b); ?>&type=<?php echo urlencode($active_type); ?>"
               style="padding:7px 16px;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;
                      border:2px solid <?php echo $a?'var(--primary)':'var(--border)'; ?>;
                      background:<?php echo $a?'var(--primary)':'var(--bg-white)'; ?>;
                      color:<?php echo $a?'white':'var(--text-mid)'; ?>;">
                <?php echo htmlspecialchars($b); ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <span style="font-size:13px;font-weight:700;color:var(--text-mid);"><i class="fas fa-filter" style="color:var(--accent);margin-right:4px;"></i>Type:</span>
            <?php foreach (['All','Campus','Off-Campus','Internship'] as $t):
                $a = ($t === $active_type);
            ?>
            <a href="placement.php?batch=<?php echo urlencode($active_batch); ?>&type=<?php echo urlencode($t); ?>"
               style="padding:7px 14px;border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;
                      border:2px solid <?php echo $a?'var(--primary)':'var(--border)'; ?>;
                      background:<?php echo $a?'var(--primary)':'var(--bg-white)'; ?>;
                      color:<?php echo $a?'white':'var(--text-mid)'; ?>;">
                <?php echo $t; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Cards -->
    <?php if (mysqli_num_rows($placements) > 0): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:20px;">
    <?php while ($p = mysqli_fetch_assoc($placements)):
        $tc = $type_color[$p['placement_type']] ?? ['bg'=>'#eee','color'=>'#333'];
    ?>
        <div style="background:var(--bg-white);border:1px solid var(--border);border-radius:12px;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .2s,box-shadow .2s;"
             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 28px rgba(0,0,0,.12)'"
             onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">

            <!-- Card top -->
            <div style="background:linear-gradient(135deg,var(--primary),var(--primary-light));padding:16px 18px;color:white;display:flex;align-items:center;gap:14px;">
                <?php if ($p['student_photo'] && file_exists('images/placements/'.$p['student_photo'])): ?>
                <img src="images/placements/<?php echo htmlspecialchars($p['student_photo']); ?>"
                     style="width:52px;height:52px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.6);flex-shrink:0;">
                <?php else: ?>
                <div style="width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
                    <i class="fas fa-user-tie"></i>
                </div>
                <?php endif; ?>
                <div>
                    <h4 style="font-size:15px;font-weight:700;margin-bottom:2px;"><?php echo htmlspecialchars($p['student_name']); ?></h4>
                    <?php if ($p['roll_number']): ?>
                    <p style="font-size:12px;opacity:.8;">Roll No: <?php echo htmlspecialchars($p['roll_number']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Card body -->
            <div style="padding:16px 18px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid var(--border);">
                    <?php if ($p['company_logo'] && file_exists('images/placements/'.$p['company_logo'])): ?>
                    <img src="images/placements/<?php echo htmlspecialchars($p['company_logo']); ?>"
                         style="height:30px;width:auto;object-fit:contain;flex-shrink:0;">
                    <?php else: ?>
                    <div style="width:36px;height:36px;background:var(--bg-light);border:1px solid var(--border);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-building" style="color:var(--primary-light);font-size:16px;"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:var(--primary);"><?php echo htmlspecialchars($p['company_name']); ?></div>
                        <?php if ($p['job_role']): ?>
                        <div style="font-size:12px;color:var(--text-mid);"><?php echo htmlspecialchars($p['job_role']); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:7px;">
                    <?php if ($p['package_lpa']): ?>
                    <span style="background:var(--primary);color:white;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:700;">
                        ₹ <?php echo number_format($p['package_lpa'],2); ?> LPA
                    </span>
                    <?php endif; ?>
                    <span style="background:<?php echo $tc['bg']; ?>;color:<?php echo $tc['color']; ?>;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:700;">
                        <?php echo htmlspecialchars($p['placement_type']); ?>
                    </span>
                    <span style="background:var(--bg-light);color:var(--text-light);padding:5px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                        <?php echo htmlspecialchars($p['year_batch']); ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:70px 20px;color:var(--text-light);">
        <i class="fas fa-briefcase" style="font-size:52px;display:block;margin-bottom:16px;opacity:.3;"></i>
        <p style="font-size:16px;">No placement records found for selected filter.</p>
    </div>
    <?php endif; ?>

</div>
</section>

<?php require_once 'includes/footer.php'; ?>
