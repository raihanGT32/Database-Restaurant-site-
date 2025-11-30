<?php
session_start();
// Include the database connection file
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Basic validation and sanitization
    if (empty($_POST['email']) || empty($_POST['password'])) {
        $error = "Please enter both email and password.";
    } else {
        $email = $conn->real_escape_string($_POST['email']);
        $password = $_POST['password']; // Password is not sanitized before hashing check

        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verify password against the stored hash
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                // Redirect to the main page after successful login
                header("Location: index.php");
                exit;
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "No user found with that email!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Delicious Restaurant</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        /* Use a consistent background image for all auth pages */
        background-image: url('https://images.unsplash.com/photo-1552566626-52f8b828add9?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover;
        background-position: center;
        /* Center content vertically and horizontally */
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }
    .login-card {
        background-color: rgba(255, 255, 255, 0.95); /* White card with slight transparency */
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2); /* Soft shadow */
        max-width: 400px;
        width: 100%;
    }
    .login-card h2 {
        color: #343a40; /* Dark text */
        margin-bottom: 25px;
        font-weight: 700;
        text-align: center;
    }
</style>
</head>
<body>

<div class="login-card">
    <h2 class="text-center">Welcome Back! 👋</h2>

    <?php if($error): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Your password" required>
        </div>
        
        <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold text-dark">
            Login
        </button>
    </form>
    
    <p class="mt-4 text-center text-muted">
        Don't have an account? <a href="signup.php" class="text-decoration-none text-warning fw-bold">Sign Up Here</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>