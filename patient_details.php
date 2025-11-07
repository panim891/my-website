<?php
// Step 1: Connect to MySQL database
$conn = new mysqli('localhost:3307', 'root', '', 'patient_data');

// Step 2: Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Step 3: Get form values (with fallback if not set)
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$gender = $_POST['gender'] ?? '';
$cnumber = $_POST['cnumber'] ?? '';
$address = $_POST['address'] ?? '';
$disease = $_POST['disease'] ?? '';
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
// Step 4: Server-side validation
if (empty($name)) {
  $error = "Please enter the patient's name.";
} elseif (empty($age) || !is_numeric($age) || $age <= 0) {
  $error = "Please enter a valid age.";
} elseif (empty($gender)) {
  $error = "Please select a gender.";
} elseif (empty($cnumber) || !is_numeric($cnumber) || strlen($cnumber) != 10) {
  $error = "Please enter a valid 10-digit contact number.";
} elseif (empty($address)) {
  $error = "Please enter the address.";
} elseif (empty($disease)) {
  $error = "Please enter disease or symptoms.";
} elseif (empty($date)) {
  $error = "Please enter date.";
} elseif (empty($time))  {
  $error = "Please enter time.";
}

  // Step 5: Use prepared statement for security
  $stmt = $conn->prepare("INSERT INTO patients (name, age, gender, contact, address, disease,date,time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sissssss", $name, $age, $gender, $cnumber, $address, $disease,$date,$time);

  if ($stmt->execute()) {
    echo "<script>
            alert('Patient record added successfully!');
            window.location.href = 'index.html';
          </script>";
    $stmt->close();
    $conn->close();
    exit();
  } else {
    $error = "Database error: " . $stmt->error;
  }


// Step 6: Show validation or database error
if (isset($error)) {
  echo "<script>
          alert('$error');
          window.history.back();
        </script>";
}

$conn->close();
?>
