<?php 
require 'db.php';
$msg = "";

// DELETE
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: placement.php?deleted=1");
    exit;
}

// ADD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $class = trim($_POST['class']);
    $company = trim($_POST['company']);
    $package = !empty($_POST['package']) ? (float)$_POST['package'] : NULL;

    if (!empty($name) && !empty($class) && !empty($company)) {

        $stmt = $conn->prepare("INSERT INTO students (name, class, company, package) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $name, $class, $company, $package);
        $stmt->execute();

        $msg = "Student added successfully";
    } else {
        $msg = "All fields except package are required";
    }
}

if (isset($_GET['deleted'])) {
    $msg = "Student deleted successfully";
}

// FETCH DATA
$result = $conn->query("SELECT * FROM students ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Placement Management</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #f2f2f2; }
        form input { margin-bottom: 10px; padding: 5px; width: 300px; }
        button { padding: 8px 15px; }
    </style>
</head>
<body>

<h2>Placement Management System</h2>

<p style="color:green;"><?php echo $msg; ?></p>

<h3>Add Student</h3>
<form method="POST">
    Name:<br>
    <input type="text" name="name" required><br>

    Class:<br>
    <input type="text" name="class" value="MCA" required><br>

    Company:<br>
    <input type="text" name="company" required><br>

    Package (LPA - optional):<br>
    <input type="number" step="0.01" name="package"><br>

    <button type="submit">Add Student</button>
</form>

<h3>Placed Students (2024-25)</h3>

<table>
<tr>
    <th>Sr.No</th>
    <th>Name</th>
    <th>Class</th>
    <th>Company</th>
    <th>Package</th>
    <th>Action</th>
</tr>

<?php 
$sr = 1;
while ($row = $result->fetch_assoc()): 
?>
<tr>
    <td><?php echo $sr++; ?></td>
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['class']); ?></td>
    <td><?php echo htmlspecialchars($row['company']); ?></td>
    <td><?php echo $row['package'] ? $row['package'] . " LPA" : "-"; ?></td>
    <td>
        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>