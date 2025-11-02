<?php
session_start();
include 'db_connect.php';

// Security Headers
header("X-Frame-Options: DENY"); // Prevent Clickjacking
header("X-Content-Type-Options: nosniff"); // Prevent MIME-type sniffing
header("X-XSS-Protection: 1; mode=block"); // Enable XSS protection
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload"); // Enforce HTTPS
header("Referrer-Policy: no-referrer"); // Hide referrer info
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header("Content-Security-Policy: default-src 'self'; " .
       "script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net; " .
       "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
       "img-src 'self' data:; " .
       "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com; " .
       "frame-ancestors 'none';");

// Ensure the user is logged in and has 'admin' role
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$query = "SELECT username, email, role FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
    $stmt->bind_param("sssi", $username, $email, $role, $id);

    if ($stmt->execute()) {
        header('Location: account_management.php');
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Account</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background-color:rgb(151, 202, 146);
        }
        .container {
            max-width: 500px;
            background: rgba(255, 255, 255, 0.3);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .form-label {
            font-weight: bold;
        }

        .btn-primary{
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
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Edit Account</h2>
    <form method="POST" action="edit_account.php?id=<?php echo $id; ?>">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select class="form-control" id="role" name="role" required>
                <option value="user" <?php if ($user['role'] === 'user') echo 'selected'; ?>>User</option>
                <option value="admin" <?php if ($user['role'] === 'admin') echo 'selected'; ?>>Admin</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Account</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>