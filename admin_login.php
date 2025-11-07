<?php
session_start();
require_once 'db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    echo "<script>alert('Please fill all fields.'); window.history.back();</script>";
    exit();
}

$stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $hash = $row['password'];

    // If password in DB is plain (not hashed), this will fail password_verify.
    // We try both: first password_verify, if that fails, fallback to plain-text compare,
    // and then re-hash the plain-text password into the DB for future use.
    if (password_verify($password, $hash)) {
        // OK - hashed password matches
        $_SESSION['admin'] = $row['username'];
        header("Location: admin_panel.php");
        exit();
    } elseif ($password === $hash) {
        // Legacy fallback: password stored as plain text (rare). Re-hash it now.
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $uStmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $uStmt->bind_param("si", $newHash, $row['id']);
        $uStmt->execute();
        $uStmt->close();

        $_SESSION['admin'] = $row['username'];
        header("Location: admin_panel.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password'); window.history.back();</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid username or password'); window.history.back();</script>";
    exit();
}

$stmt->close();
$conn->close();
?>
