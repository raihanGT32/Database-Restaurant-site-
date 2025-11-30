<?php
include 'db.php';
$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic input validation (should be more robust in production)
    if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password'])) {
        $error = "Please fill in all fields.";
    } else {
        $username = $conn->real_escape_string($_POST['username']);
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
        // Check if user already exists (basic check)
        $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $error = "Username or Email already exists.";
        } else {
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
            if ($conn->query($sql)) {
                $success = "Signup successful. <a href='login.php' class='alert-link'>Login here</a>";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up | Delicious Restaurant</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        /* Use a background image related to a restaurant */
        background-image: url('https://images.unsplash.com/photo-1544025166-41712a20e897?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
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
    .signup-card {
        background-color: rgba(255, 255, 255, 0.95); /* White card with slight transparency */
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2); /* Soft shadow */
        max-width: 400px;
        width: 100%;
    }
    .signup-card h2 {
        color: #343a40; /* Dark text */
        margin-bottom: 25px;
        font-weight: 700;
        text-align: center;
    }
</style>
</head>
<body>

<div class="signup-card">
    <h2 class="text-center">Create Your Delicious Account 🍽️</h2>

    <?php if($error): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success" role="alert">
            <?= $success; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Minimum 6 characters" required>
        </div>
        
        <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold text-dark">
            Sign Up
        </button>
    </form>
    
    <p class="mt-4 text-center text-muted">
        Already have an account? <a href="login.php" class="text-decoration-none text-warning fw-bold">Login Here</a>
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>