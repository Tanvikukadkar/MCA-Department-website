<?php
require_once 'auth.php';
$admin_title = 'Manage Merit Status';
$msg = '';

// DELETE STUDENT
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    mysqli_query($conn, "DELETE FROM merit WHERE id=$id");

    header('Location: Meritstatus.php?deleted=1');
    exit;
}

// ADD STUDENT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $marks = (int)$_POST['marks'];
    $rank  = (int)$_POST['rank'];

    if ($name && $marks && $rank) {

        mysqli_query($conn, "INSERT INTO merit (name, marks, rank) 
                             VALUES ('$name', '$marks', '$rank')");

        $msg = '<div class="alert alert-success">
                <i class="fas fa-check-circle"></i> Student added successfully.
                </div>';
    }
}

if (isset($_GET['deleted'])) {
    $msg = '<div class="alert alert-success">
            <i class="fas fa-check-circle"></i> Student deleted.
            </div>';
}

$students = mysqli_query($conn, "SELECT * FROM merit ORDER BY rank ASC");

require_once 'admin_header.php';
?>

<h2 style="font-family:var(--font-heading);color:var(--primary);margin-bottom:22px;font-size:22px;">
    <i class="fas fa-user-graduate" style="color:var(--accent);"></i> Manage Merit Status
</h2>

<?php echo $msg; ?>

<!-- ADD STUDENT FORM -->
<div class="admin-card">
    <h3><i class="fas fa-plus"></i> Add Student</h3>

    <form method="POST">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
            
            <div class="form-group">
                <label>Student Name *</label>
                <input type="text" name="name" required placeholder="Enter name">
            </div>

            <div class="form-group">
                <label>Marks *</label>
                <input type="number" name="marks" required placeholder="Enter marks">
            </div>

            <div class="form-group">
                <label>Rank *</label>
                <input type="number" name="rank" required placeholder="Enter rank">
            </div>

        </div>

        <button type="submit" class="btn btn-primary" style="margin-top:16px;">
            <i class="fas fa-save"></i> Add Student
        </button>
    </form>
</div>

<!-- SHOW STUDENTS -->
<div class="admin-card">
    <h3>
        <i class="fas fa-list"></i> Merit List (<?php echo mysqli_num_rows($students); ?>)
    </h3>

    <?php if (mysqli_num_rows($students) > 0): ?>
    <table style="width:100%;border-collapse:collapse;">
        <tr style="background:var(--primary);color:white;">
            <th style="padding:10px;">Rank</th>
            <th>Name</th>
            <th>Marks</th>
            <th>Action</th>
        </tr>

        <?php while ($s = mysqli_fetch_assoc($students)): ?>
        <tr style="text-align:center;border-bottom:1px solid #ddd;">
            <td><?php echo $s['rank']; ?></td>
            <td><?php echo htmlspecialchars($s['name']); ?></td>
            <td><?php echo $s['marks']; ?></td>
            <td>
                <a href="Meritstatus.php?delete=<?php echo $s['id']; ?>"
                   onclick="return confirm('Delete this student?')"
                   class="btn-sm btn-danger">
                   <i class="fas fa-trash"></i> Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>
    <?php else: ?>
        <p style="color:var(--text-light);">No students added yet.</p>
    <?php endif; ?>
</div>

<?php require_once 'admin_footer.php'; ?>
