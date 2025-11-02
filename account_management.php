<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Management</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Custom Color Palette for EcoReads */
        body {
            background: linear-gradient(to bottom, #B2D8B5, #D7ECD9, #F3F9F1);
            color: #2F4F39;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #4CAF50;
        }

        .navbar-brand, .nav-link {
            color: #F5FFF5 !important;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .form-label {
            color: #2F4F39;
            font-weight: bold;
        }

        .form-control {
            background-color: #E8F6E8;
            border: 1px solid #4CAF50;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 5px #2F4F39;
            border-color: #2F4F39;
        }

        button.btn-primary {
            background-color: #66BB6A;
            border-color: #66BB6A;
        }

        button.btn-primary:hover {
            background-color: #388E3C;
            border-color: #388E3C;
        }

        h2 {
            color: #4CAF50;
        }

        .card {
            background-color: #F3F9F1;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .container {
            margin-top: 2rem;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="post_dashboard.php">Post Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="comments_dashboard.php">Comments Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="account_management.php">Account Management</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center">Account Management</h2>
    <a href="create_account.php" class="btn btn-success mb-3">Create New Account</a>

    <table class="table table-bordered table-striped mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Security Headers
            header("X-Frame-Options: DENY"); // Prevent Clickjacking
            header("X-Content-Type-Options: nosniff"); // Prevent MIME-type sniffing
            header("X-XSS-Protection: 1; mode=block"); // Enable XSS protection
            header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload"); // Enforce HTTPS
            header("Referrer-Policy: no-referrer"); // Hide referrer info
            header("Cache-Control: no-store, no-cache, must-revalidate");
            header("Pragma: no-cache");
            header("Expires: 0");
            // header("Content-Security-Policy: default-src 'self'; " .
            //     "script-src 'self' https://code.jquery.com https://cdn.jsdelivr.net; " .
            //     "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " .
            //     "img-src 'self' data:; " .
            //     "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com; " .
            //     "frame-ancestors 'none';");

            include 'db_connect.php';
            $query = "SELECT id, username, email, role FROM users";
            $result = $conn->query($query);
            if ($result->num_rows > 0) {
                while ($user = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
                    echo "<td>
                            <a href='edit_account.php?id=" . $user['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                            <button class='btn btn-danger btn-sm delete-btn' data-id='" . $user['id'] . "' data-bs-toggle='modal' data-bs-target='#deleteModal'>Delete</button>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='text-center'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Account Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this account?</p>
                <form id="deleteForm">
                    <input type="hidden" name="user_id" id="user_id">
                    <label for="adminPassword" class="form-label">Enter Admin Password:</label>
                    <input type="password" class="form-control" name="password" id="adminPassword" required>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-danger">Confirm Delete</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $(".delete-btn").click(function() {
        let userId = $(this).data("id");
        $("#user_id").val(userId);
    });

    $("#deleteForm").submit(function(event) {
        event.preventDefault();
        $.ajax({
            type: "POST",
            url: "delete_account.php",
            data: $(this).serialize(),
            success: function(response) {
                alert(response);
                location.reload();
            }
        });
    });
});
</script>

</body>
</html>
