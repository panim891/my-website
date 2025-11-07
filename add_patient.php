<?php
// add_patient.php - shows form and handles POST submit
require_once 'db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // collect and validate
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? '';
    $contact = trim($_POST['cnumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $disease = trim($_POST['disease'] ?? '');
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    $error = '';
    if ($name === '') $error = "Please enter name.";
    elseif ($age <= 0) $error = "Please enter valid age.";
    elseif ($gender === '') $error = "Please select gender.";
    elseif (!preg_match('/^\d{10}$/', $contact)) $error = "Enter valid 10-digit contact.";
    elseif ($address === '') $error = "Enter address.";
    elseif ($disease === '') $error = "Enter disease/symptoms.";
    elseif ($date === '') $error = "Enter date.";
    elseif ($time === '') $error = "Enter time.";

    if ($error === '') {
        $stmt = $conn->prepare("INSERT INTO patients (name, age, gender, contact, address, disease, date, time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissssss", $name, $age, $gender, $contact, $address, $disease, $date, $time);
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
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Add Patient</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="form-box">
    <h2>Add Patient</h2>
    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <label>Name</label><input type="text" name="name" required />
      <label>Age</label><input type="number" name="age" required />
      <label>Gender</label>
      <select name="gender" required>
        <option value="">--Select--</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
      <label>Contact</label><input type="text" name="cnumber" required />
      <label>Address</label><input type="text" name="address" required />
      <label>Disease / Symptoms</label><input type="text" name="disease" required />
      <label>Date</label><input type="date" name="date" required />
      <label>Time</label><input type="time" name="time" required />
      <button type="submit">Add</button>
      <a class="btn" href="admin_panel.php">Back</a>
    </form>
  </div>
</body>
</html>
