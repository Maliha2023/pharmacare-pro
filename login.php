<?php
// Database connection include
include('db.php');
session_start();

// Redirect to dashboard if already logged in
if(isset($_SESSION['user'])){
    header("location: index.php");
    exit();
}

// Handling the login form submission
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check credentials against database
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $user_data = mysqli_fetch_assoc($result);
        
        // Store user information in session
        $_SESSION['user'] = $user_data['username'];
        $_SESSION['role'] = $user_data['role'];
        
        // Redirect to the main dashboard
        header("location: index.php");
        exit();
    } else {
        // Display error for invalid login
        echo "<script>alert('Invalid Username or Password. Please try again.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCare | Secure Login</title>
    <style>
        body { 
            background: #f0f2f5; 
            font-family: 'Segoe UI', Arial, sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .login-container { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 360px; 
            text-align: center; 
        }
        .logo { 
            color: #2ecc71; 
            font-size: 28px; 
            font-weight: bold; 
            margin-bottom: 10px; 
            display: block;
        }
        h2 { color: #333; margin-bottom: 30px; font-weight: 500; }
        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            box-sizing: border-box; 
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus { border-color: #2ecc71; outline: none; }
        button { 
            width: 100%; 
            padding: 14px; 
            background: #2ecc71; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px; 
            font-weight: 600; 
            transition: background 0.3s;
        }
        button:hover { background: #27ae60; }
        .footer-hint { 
            margin-top: 25px; 
            font-size: 13px; 
            color: #888; 
            background: #f9f9f9; 
            padding: 10px; 
            border-radius: 5px; 
        }
    </style>
</head>
<body>
    <div class="login-container">
        <span class="logo">PharmaCare</span>
        <h2>System Login</h2>
        <form method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login">Login to Dashboard</button>
        </form>
        <div class="footer-hint">
            <strong>Demo Credentials:</strong><br>
            Admin: admin / 123<br>
            User: user1 / 123
        </div>
    </div>
</body>
</html>