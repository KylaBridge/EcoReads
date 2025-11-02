<?php
session_start();

// Generate CSRF token if not set
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Security headers to prevent attacks
header("X-Frame-Options: DENY"); // Prevents Clickjacking
header("X-XSS-Protection: 1; mode=block"); // Protects against XSS attacks
header("X-Content-Type-Options: nosniff"); // Prevents MIME-type sniffing
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload"); // Forces HTTPS
header("Referrer-Policy: no-referrer"); // Prevents sending referrer info
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Content Security Policy (CSP) - Prevents XSS and Clickjacking
$nonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; " .
       "script-src 'self' 'nonce-$nonce' https://cdn.jsdelivr.net; " .
       "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
       "img-src 'self' data:; " .
       "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com https://cdn.jsdelivr.net; " .
       "frame-ancestors 'none';");


// Database Connection
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF validation failed!");
    }

    // Sanitize input
    $username = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password']; // Store plain password temporarily

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // Password Strength Validation
    if (strlen($password) < 8 || 
        !preg_match('/[A-Z]/', $password) ||  // At least one uppercase letter
        !preg_match('/[a-z]/', $password) ||  // At least one lowercase letter
        !preg_match('/\d/', $password) ||     // At least one number
        !preg_match('/[\W_]/', $password)) {  // At least one special character
        die("Password must be at least 8 characters long and include an uppercase letter, lowercase letter, number, and special character.");
    }

    // Securely hash the password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Use a prepared statement to insert user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a></div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

</head>
<style>
body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background-image: url("Ecobg.gif");
    background-repeat: no-repeat;
    background-size: cover;
    font-family: 'Arial', sans-serif;
    color: rgb(62, 140, 58); /* Set text color to green */
    font-weight: bold; /* Make all text bold */
}

.container {
    background: rgba(255, 255, 255, 0.3); /* Transparent white background */
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    width: 100%;
    max-width: 350px;
    animation: fadeIn 0.5s ease-in;
    backdrop-filter: blur(15px); /* Blur the content behind the container */
    -webkit-backdrop-filter: blur(15px); /* For Safari compatibility */
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.login-container h2 {
    color: #4b7d4b;
    font-weight: bold;
    margin-bottom: 20px;
    text-align: center; /* Center the title horizontally */
    margin-top: 0; /* Optional: Remove any top margin if needed */
}

.form-control {
    border: 2px solid rgb(54, 213, 57); /* Green border */
    border-radius: 8px;
    padding: 12px;
    background: #f5faff;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: rgb(58, 140, 73); /* Green border on focus */
    box-shadow: 0px 0px 5px rgba(58, 140, 73, 0.3); /* Green shadow on focus */
}

.btn-login {
    background-color: rgb(58, 140, 73); /* Green button */
    color: white;
    border-radius: 8px;
    padding: 12px;
    width: 100%;
    border: none;
    font-weight: bold; /* Bold text in button */
    transition: all 0.3s ease;
}

.btn-login:hover {
    background-color: rgb(45, 109, 50); /* Darker green on hover */
    transform: scale(1.02);
}

.register-link {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
    color: #666;
}

.register-link a {
    color: rgb(58, 140, 73); /* Green link */
    text-decoration: none;
    font-weight: bold; /* Make the link bold */
}

.register-link a:hover {
    text-decoration: underline;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
}

/* Specific style for the "Register" button */
.btn-login {
    background-color: rgb(58, 140, 73); /* Green button */
    color: white;
    border-radius: 8px;
    padding: 12px;
    width: 100%;
    border: none;
    font-weight: bold; /* Bold text in button */
    transition: all 0.3s ease;
}

.btn-register:hover {
    background-color: rgb(45, 109, 50); /* Darker green on hover */
    transform: scale(1.02);
}

    </style>
<body>
<div class="container mt-5">
    <h2 class="text-center">Register</h2>
    <form method="POST" action="" class="mt-4" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <input type="password" class="form-control" id="password" name="password" required autocomplete="new-password">
                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>
        <button type="submit" class="btn-login">Register</button>

        <div class="register-link">
            Already have an account? <a href="login.php">Log in</a>
        </div>

    </form>
</div>
<script nonce="<?php echo $nonce; ?>" >
    document.getElementById("togglePassword").addEventListener("click", function () {
        const passwordField = document.getElementById("password");
        const icon = this.querySelector("i");

        if (passwordField.type === "password") {
            passwordField.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            passwordField.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    });

    document.addEventListener("DOMContentLoaded", function () {
    document.querySelector("form").addEventListener("submit", function (event) {
        let password = document.getElementById("password").value;
        let errorMessage = "";

        if (password.length < 8) {
            errorMessage = "Password must be at least 8 characters long.";
        } else if (!/[A-Z]/.test(password)) {
            errorMessage = "Password must contain at least one uppercase letter.";
        } else if (!/[a-z]/.test(password)) {
            errorMessage = "Password must contain at least one lowercase letter.";
        } else if (!/\d/.test(password)) {
            errorMessage = "Password must contain at least one number.";
        } else if (!/[\W_]/.test(password)) {
            errorMessage = "Password must contain at least one special character.";
        }

        if (errorMessage) {
            event.preventDefault(); // Stop form submission
            alert(errorMessage); // Show validation error
        }
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>