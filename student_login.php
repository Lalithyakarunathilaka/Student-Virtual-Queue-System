<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentId = trim($_POST['student_id']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM students WHERE student_id = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $studentId, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    if ($student) {
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_db_id'] = $student['id'];
        $_SESSION['student_name'] = $student['student_name'];
        $_SESSION['student_id'] = $student['student_id'];

        header("Location: student_dashboard.php");
        exit();
    } else {
        $error = "Invalid student ID or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="center-page">
    <div class="container small">
        <h1>Student Login</h1>
        <a href="index.php" class="back-link">← Back to Home</a>

        <form method="POST" class="form-card stylish-form">
            <label>Student ID</label>
            <input type="text" name="student_id" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn full-btn">Login</button>
        </form>

        <?php if ($error): ?>
            <div class="result-card error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- <div class="result-card">
            <p><strong>Demo Login</strong></p>
            <p>Student ID: IT2026001</p>
            <p>Password: 1234</p>
        </div> -->
    </div>
</body>
</html>