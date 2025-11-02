<?php
session_start();
include 'db_connect.php';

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

// Ensure the user is logged in and has 'admin' role
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);

    if ($stmt->execute()) {
        header('Location: account_management.php');
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        /* Custom Styles */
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

        .card {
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

        h2 {
            color: #4b7d4b;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center; /* Center the title horizontally */
            margin-top: 0; 
        }

        .form-label {
            text-align: left;
            display: block;
            color: #4b7d4b;
            font-size: 0.9rem;
        }

        .form-control {
            background-color: #f8f9fa;
            border: 1px solid #000;
            border-radius: 10px;
            color: #4b7d4b;
            padding: 10px;
        }

        .form-control:focus {
            box-shadow: 0 0 5px #000;
            border-color: #000;
        }

        .btn-primary {
            background-color: rgb(58, 140, 73);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            padding: 10px;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: rgb(45, 109, 50); /* Darker green on hover */
             transform: scale(1.02);
        }

        .btn-link {
            color: #4b7d4b;
            text-decoration: none;
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        .btn-link:hover {
            text-decoration: underline;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>
        <form method="POST" action="create_account.php" autocomplete="off">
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
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Account</button>
            <a href="account_management.php" class="btn-link">Back</a>
        </form>
    </div>
    <script nonce="<?php echo $nonce; ?>">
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
