<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="icon" href="icon.png" sizes="64x64" type="image/png">
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form class="glass-form" action="" method="post">
                <h2>Create Account</h2>
                <div class="input-group">
                    <label for="signupName">Name</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" id="signupName" name="Username" placeholder="Enter your name" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="signupEmail">Email</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" id="signupEmail" name="Email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="signupPassword">Password</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="signupPassword" name="password" placeholder="Create a password" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm your password" required>
                    </div>
                </div>
                <input type="submit" class="submit-btn" value="Sign Up">
                <div class="switch-text">
                    Already have an account? <a href="http://localhost/the%20lost%20chapter/login.php">Log in</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['confirm_password'] === $_POST['password']) {
        $email = $_POST['Email'];
        $username = $_POST['Username'];
        $password = $_POST['password'];

        if (!empty($email) && !empty($username) && !empty($password)) {
            $conn = mysqli_connect("localhost", "root", "", "the_lost_chapter");

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $checkQuery = "SELECT * FROM sign_in WHERE Username = ?";
            $stmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $checkResult = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($checkResult) > 0) {
                echo "Username already exists. Please choose a different username.";
            } else {
                $insert = "INSERT INTO sign_in (Email, Username, Password) VALUES (?, ?, ?)";
                $stmt = mysqli_prepare($conn, $insert);
                mysqli_stmt_bind_param($stmt, "sss", $email, $username, $password);
                if (mysqli_stmt_execute($stmt)) {
                    $query = "SELECT User_ID FROM sign_in WHERE Username = ?";
                    $stmt = mysqli_prepare($conn, $query);
                    mysqli_stmt_bind_param($stmt, "s", $username);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result);
                        $_SESSION["User_ID"] = $row['User_ID'];
                        $_SESSION['Username'] = $username;
                        $_SESSION['signed_up'] = true;
                        header("Location: Homepage.php");
                        exit;
                    } else {
                        echo "Error retrieving user information.";
                    }
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            }
            mysqli_close($conn);
        }
    } else {
        echo "Passwords do not match.";
    }
}
?>
