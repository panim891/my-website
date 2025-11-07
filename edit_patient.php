<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: admin_panel.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // update
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? '';
    $contact = trim($_POST['cnumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $disease = trim($_POST['disease'] ?? '');
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if ($name === '') $error = "Please enter name.";
    elseif ($age <= 0) $error = "Please enter valid age.";
    elseif ($gender === '') $error = "Please select gender.";
    elseif (!preg_match('/^\d{10}$/', $contact)) $error = "Enter valid 10-digit contact.";
    else {
        $stmt = $conn->prepare("UPDATE patients SET name=?, age=?, gender=?, contact=?, address=?, disease=?, date=?, time=? WHERE id=?");
        $stmt->bind_param("sissssssi", $name, $age, $gender, $contact, $address, $disease, $date, $time, $id);
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: admin_panel.php");
            exit();
        } else {
            $error = "DB error: " . $stmt->error;
            $stmt->close();
        }
    }
} else {
    // fetch current
    $stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows !== 1) {
        $stmt->close();
        header("Location: admin_panel.php");
        exit();
    }
    $row = $res->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Edit Patient</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="form-box">
    <h2>Edit Patient</h2>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" action="">
      <label>Name</label><input type="text" name="name" required value="<?= htmlspecialchars($row['name'] ?? '') ?>" />
      <label>Age</label><input type="number" name="age" required value="<?= htmlspecialchars($row['age'] ?? '') ?>" />
      <label>Gender</label>
      <select name="gender" required>
        <option value="">--Select--</option>
        <option value="Male" <?= (isset($row['gender']) && $row['gender']=='Male')?'selected':'' ?>>Male</option>
        <option value="Female" <?= (isset($row['gender']) && $row['gender']=='Female')?'selected':'' ?>>Female</option>
        <option value="Other" <?= (isset($row['gender']) && $row['gender']=='Other')?'selected':'' ?>>Other</option>
      </select>
      <label>Contact</label><input type="text" name="cnumber" required value="<?= htmlspecialchars($row['contact'] ?? '') ?>" />
      <label>Address</label><input type="text" name="address" required value="<?= htmlspecialchars($row['address'] ?? '') ?>" />
      <label>Disease / Symptoms</label><input type="text" name="disease" required value="<?= htmlspecialchars($row['disease'] ?? '') ?>" />
      <label>Date</label><input type="date" name="date" required value="<?= htmlspecialchars($row['date'] ?? '') ?>" />
      <label>Time</label><input type="time" name="time" required value="<?= htmlspecialchars($row['time'] ?? '') ?>" />
      <button type="submit">Update</button>
      <a class="btn" href="admin_panel.php">Cancel</a>
    </form>
  </div>
</body>
</html>
<?php $conn->close(); ?>
