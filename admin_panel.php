<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}
require_once 'db.php';
$result = $conn->query("SELECT * FROM patients ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Panel</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="container">
    <h2>Patient Records</h2>
    <div class="top-actions">
      <span>Logged in as: <?= htmlspecialchars($_SESSION['admin']) ?></span>
      <a class="btn" href="logout.php">Logout</a>
      <a class="btn" href="add_patient.php">Add Patient</a>
    </div>

    <table class="data-table" border="1" cellpadding="8" cellspacing="0">
      <tr>
        <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th>
        <th>Address</th><th>Disease</th><th>Date</th><th>Time</th><th>Action</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['age']) ?></td>
        <td><?= htmlspecialchars($row['gender']) ?></td>
        <td><?= htmlspecialchars($row['contact']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td><?= htmlspecialchars($row['disease']) ?></td>
        <td><?= htmlspecialchars($row['date']) ?></td>
        <td><?= htmlspecialchars($row['time']) ?></td>
        <td>
          <a href="edit_patient.php?id=<?= urlencode($row['id']) ?>">Edit</a> |
          <a href="delete_patient.php?id=<?= urlencode($row['id']) ?>" onclick="return confirm('Delete this record?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
<?php
$result->free();
$conn->close();
?>
