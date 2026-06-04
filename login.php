
<?php
session_start(); 

$conn = mysqli_connect("localhost", "root", "", "the_lost_chapter");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['UserName'], $_POST['Email'], $_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['UserName']);
    $email = mysqli_real_escape_string($conn, $_POST['Email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT user_ID, UserName FROM sign_in WHERE UserName='$username' AND Email='$email' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION["User_ID"] = $row['user_ID'];
        $_SESSION['Username'] = $row['UserName'];
        $_SESSION['signed_up'] = true;

        header("Location: Homepage.php");
        exit;
    } 
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" href="icon.png" sizes="64x64" type="image/png">
        <link rel="stylesheet" href="design.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form class="glass-form" action="login.php" method="post">
                <h2>Welcome Back</h2>
                <div class="input-group">
                    <label for="loginName">Name</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" id="loginName" name="UserName" placeholder="Enter your name" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="loginEmail">Email</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input type="email" id="loginEmail" name="Email" placeholder="Enter your email" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="loginPassword">Password</label>
                    <div class="input-with-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
                    </div>
                </div>
                <input type="submit" class="submit-btn" value="Log In">
                <div class="switch-text">
                    <p>Don't have an account? <a href="http://localhost/the_lost_chapter/sign_up.php">Sign up</a></p>
                </div>
            </form>
        </div>
    </div>
    </body>
    </html>
    