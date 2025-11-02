<?php
session_start();
include 'db_connect.php';

// Security headers to prevent attacks
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Content Security Policy (CSP)
$nonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; " .
       "script-src 'self' 'nonce-$nonce' https://cdn.jsdelivr.net; " .
       "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
       "img-src 'self' data:; " .
       "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com https://cdn.jsdelivr.net; " .
       "frame-ancestors 'none';");

// Prevent session hijacking
if (!isset($_SESSION['regenerated'])) {
    session_regenerate_id(true);
    $_SESSION['regenerated'] = true;
}

// Set session timeout
$session_timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_timeout) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
$_SESSION['last_activity'] = time();

// Login attempt limit settings
$max_attempts = 3;
$lockout_duration = 60; // should be 15 minutes (900 seconds)

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_time'] = null;
}

// Check if the user is locked out
if ($_SESSION['login_attempts'] >= $max_attempts && $_SESSION['lockout_time'] > time()) {
    $remaining_time = $_SESSION['lockout_time'] - time();
    echo "<div class='alert alert-danger'>Too many failed attempts. Try again in " . ceil($remaining_time / 60) . " minutes.</div>";
    exit;
} elseif ($_SESSION['lockout_time'] !== null && $_SESSION['lockout_time'] <= time()) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_time'] = null;
}

// Handle login process
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        echo "<div class='alert alert-danger'>Please fill in all fields.</div>";
    } else {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $dbPassword = $user['password'];

            if (password_verify($password, $dbPassword)) {
                // Successful login, reset failed attempts
                $_SESSION['login_attempts'] = 0;
                $_SESSION['lockout_time'] = null;

                // Start session
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['user_id'] = $user['id'];

                echo "<div class='alert alert-success'>Login successful! Welcome, {$user['username']}.</div>";

                if ($user['role'] === 'admin') {
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    header("Location: user_dashboard.php");
                    exit();
                }
            } else {
                // Failed login attempt
                $_SESSION['login_attempts']++;

                if ($_SESSION['login_attempts'] >= $max_attempts) {
                    $_SESSION['lockout_time'] = time() + $lockout_duration;
                    echo "<div class='alert alert-danger'>Too many failed attempts. Please try again in 15 minutes.</div>";
                } else {
                    $remaining_attempts = $max_attempts - $_SESSION['login_attempts'];
                    echo "<div class='alert alert-danger'>Invalid username or password. You have $remaining_attempts attempts left.</div>";
                }
            }
        } else {
            $_SESSION['login_attempts']++;

            if ($_SESSION['login_attempts'] >= $max_attempts) {
                $_SESSION['lockout_time'] = time() + $lockout_duration;
                echo "<div class='alert alert-danger'>Too many failed attempts. Please try again in 15 minutes.</div>";
            } else {
                $remaining_attempts = $max_attempts - $_SESSION['login_attempts'];
                echo "<div class='alert alert-danger'>Invalid username or password. You have $remaining_attempts attempts left.</div>";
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
    <title>Login</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
          /* Background Styling */
          body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("Ecobg.gif");
            background-repeat: no-repeat;
            background-size: cover;
            font-family: 'Arial', sans-serif;
        }

        /* Login Container */
        .login-container {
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

        /* Title */
/* Title */
        .login-container h2 {
            color: #4b7d4b;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center; /* Center the title horizontally */
            margin-top: 0; /* Optional: Remove any top margin if needed */
        }


        /* Input Fields */
        .form-control {
            border: 2px solid #a8d5a8;
            border-radius: 8px;
            padding: 12px;
            background: #f9fef9;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4b7d4b;
            box-shadow: 0px 0px 5px rgba(75, 125, 75, 0.5);
        }

        /* Login Button */
        .btn-login {
            background-color: #5a8c5a;
            color: white;
            border-radius: 8px;
            padding: 12px;
            width: 100%;
            border: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #4b7d4b;
            transform: scale(1.05);
        }

        /* Register Link */
        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .register-link a {
            color: #5a8c5a;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Error Message */
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-label {
            text-align: left;
            display: block;
            font-weight: bold;
            color: #4b7d4b;
        }
        


    </style>
</head>
<body>
    <div class="login-container">
    <div class="card-body">
                        <h3 class="text-center mb-4">Log In</h3>
                        <form method="POST" action="login.php" autocomplete="off">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn-login">Log In</button>
                            </div>
                            <p class="register-link">Don't have an account? <a href="register.php">Register</a></p>
                        </form>
                    </div>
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
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
