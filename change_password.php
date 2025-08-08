<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "vehiclenow";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_SESSION["email"];
$success_message = $error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])) {
    $current_password = md5($_POST["current_password"]);
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    // Check if new passwords match
    if ($new_password !== $confirm_password) {
        $error_message = "New passwords do not match.";
    } else {
        // Check if current password is correct
        $sql = "SELECT * FROM users WHERE EMAIL = '$email' AND PASSWORD = '$current_password'";
        $result = $conn->query($sql);
        if ($result->num_rows === 1) {
            // Update password
            $hashed_new_password = md5($new_password); // For now, use md5 to match existing system
            $now = date('Y-m-d H:i:s');
            $update_sql = "UPDATE users SET PASSWORD = '$hashed_new_password', PASSWORD_CHANGED_AT = '$now' WHERE EMAIL = '$email'";
            if ($conn->query($update_sql) === TRUE) {
                $success_message = "Password changed successfully.";
            } else {
                $error_message = "Error updating password: " . $conn->error;
            }
        } else {
            $error_message = "Current password is incorrect.";
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - VehicleNow</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; background: #f5f7fa; }
        .container { max-width: 400px; margin: 80px auto; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); padding: 2rem; }
        h2 { text-align: center; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        input[type="password"] { width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 5px; }
        .btn { width: 100%; padding: 0.8rem; background: #3498db; color: #fff; border: none; border-radius: 5px; font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 1rem; }
        .btn:hover { background: #2980b9; }
        .message { text-align: center; margin-bottom: 1rem; color: #e74c3c; }
        .success { color: #27ae60; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Change Password</h2>
        <?php if($error_message): ?>
            <div class="message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <?php if($success_message): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" name="change_password" class="btn">Change Password</button>
        </form>
    </div>
</body>
</html>
