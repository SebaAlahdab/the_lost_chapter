<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "the_lost_chapter");

if (!$conn) {
    die("<script>alert('Database connection failed: " . mysqli_connect_error() . "');</script>");
}

if (isset($_POST['new_password'], $_POST['confirm_new_password'], $_POST['Email'], $_POST['current_password'])) {
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_new_password = mysqli_real_escape_string($conn, $_POST['confirm_new_password']);

    if ($new_password === $confirm_new_password) {
        $sql = "UPDATE sign_in SET password = ? WHERE Email = ? AND password = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $new_password, $email, $current_password);

        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                header('Location:login.php');
                exit();
            } else {
                echo "<script>alert('User not found or the current password is incorrect.');</script>";
            }
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('The new password and its confirmation do not match.');</script>";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form class="glass-form" action="" method="post">
                <h2>Change Password</h2>
                <div class="input-group">
                    <label for="email">Email</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" id="email" name="Email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="currentPassword">Current Password</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="16" r="1"/><rect x="3" y="10" width="18" height="12" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/></svg>
                        <input type="password" id="currentPassword" name="current_password" placeholder="Enter current password" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="newPassword">New Password</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="newPassword" name="new_password" placeholder="Enter new password" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="confirmNewPassword">Confirm New Password</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="confirmNewPassword" name="confirm_new_password" placeholder="Confirm new password" required>
                    </div>
                </div>
                <input type="submit" class="submit-btn" value="Change Password">
                <div class="switch-text">
                    <a href="http://localhost/the%20lost%20chapter/login.php">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
