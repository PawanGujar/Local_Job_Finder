<?php
session_start();
include 'includes/db.php';  // Include your DB connection

$error = '';  // Error message variable

// Handle Login
if (isset($_POST['login'])) {
    $email = $_POST['login_email'];
    $password = $_POST['login_password'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            header("Location: profile.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $name = $_POST['register_name'];
    $email = $_POST['register_email'];
    $password = password_hash($_POST['register_password'], PASSWORD_BCRYPT);  // Hash the password
    $user_type = $_POST['register_user_type'];
    $skills = $_POST['register_skills'];
    $location = $_POST['register_location'];

    // Check if email already exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Email is already registered.";
    } else {
        // Insert user into database
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type, skills, location) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $password, $user_type, $skills, $location);

        if ($stmt->execute()) {
            header("Location: login.php");  // Redirect to login page after registration
            exit;
        } else {
            $error = "Registration failed: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Login / Register</h2>

    <!-- Error Message -->
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <!-- Tabbed Navigation -->
    <ul class="nav nav-tabs" id="authTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="login-tab" data-bs-toggle="tab" href="#login" role="tab" aria-controls="login" aria-selected="true">Login</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="register-tab" data-bs-toggle="tab" href="#register" role="tab" aria-controls="register" aria-selected="false">Register</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content mt-3" id="authTabsContent">
        <!-- Login Form -->
        <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="login_email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="login_email" id="login_email" required>
                </div>
                <div class="mb-3">
                    <label for="login_password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="login_password" id="login_password" required>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </form>
        </div>

        <!-- Register Form -->
        <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="register_name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="register_name" id="register_name" required>
                </div>
                <div class="mb-3">
                    <label for="register_email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="register_email" id="register_email" required>
                </div>
                <div class="mb-3">
                    <label for="register_password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="register_password" id="register_password" required>
                </div>
                <div class="mb-3">
                    <label for="register_user_type" class="form-label">User Type</label>
                    <select class="form-control" name="register_user_type" id="register_user_type" required>
                        <option value="seeker">Job Seeker</option>
                        <option value="provider">Service Provider</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="register_skills" class="form-label">Skills</label>
                    <textarea class="form-control" name="register_skills" id="register_skills" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="register_location" class="form-label">Location</label>
                    <input type="text" class="form-control" name="register_location" id="register_location" required>
                </div>
                <button type="submit" name="register" class="btn btn-primary">Register</button>
            </form>
        </div>
    </div>
</div>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
