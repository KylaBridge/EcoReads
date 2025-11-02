<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Database connection
include 'db_connect.php';

header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Content-Security-Policy: default-src 'self'; " .
       "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; " . 
       "style-src 'self' 'unsafe-inline'; " . 
       "img-src 'self' data:; " . 
       "font-src 'self' https://fonts.googleapis.com https://fonts.gstatic.com;");
header("Referrer-Policy: no-referrer");
// Fetch comments
$query = "SELECT comments.id, comments.comment, comments.created_at, users.username AS comment_author, posts.title AS post_title
          FROM comments
          LEFT JOIN users ON comments.user_id = users.id
          LEFT JOIN posts ON comments.post_id = posts.id
          ORDER BY comments.created_at DESC";
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}

// Handle comment deletion
if (isset($_POST['delete'])) {
    $comment_id = $_POST['comment_id'];

    $ignore_query = "SET FOREIGN_KEY_CHECKS = 0";
    $stmt = $conn->prepare($ignore_query);
    $stmt->execute();

    $delete_query = "DELETE FROM comments WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('i', $comment_id);
    $stmt->execute();

    $ignore_query = "SET FOREIGN_KEY_CHECKS = 1";
    $stmt = $conn->prepare($ignore_query);
    $stmt->execute();
    header('Location: admin_dashboard.php');
    exit;
}

// Handle comment update
if (isset($_POST['update'])) {
    $comment_id = $_POST['comment_id'];
    $updated_comment = $_POST['updated_comment'];
    $update_query = "UPDATE comments SET comment = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('si', $updated_comment, $comment_id);
    $stmt->execute();
    header('Location: admin_dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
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
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="post_dashboard.php">Post Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Comments Management</h2>
        <?php if ($result->num_rows > 0): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Comment</th>
                        <th>Author</th>
                        <th>Post</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['comment']); ?></td>
                            <td><?php echo htmlspecialchars($row['comment_author']); ?></td>
                            <td><?php echo htmlspecialchars($row['post_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td>
                                <form method="post" class="d-inline">
                                    <input type="hidden" name="comment_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                <button class="btn btn-primary btn-sm" onclick="editComment(<?php echo $row['id']; ?>, '<?php echo addslashes($row['comment']); ?>')">Edit</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-muted">No comments available.</p>
        <?php endif; ?>
    </div>

    <div class="modal" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Comment</h5>
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="hidden" id="comment_id" name="comment_id">
                        <div class="form-group">
                            <label for="updated_comment">Comment:</label>
                            <textarea class="form-control" id="updated_comment" name="updated_comment" required></textarea>
                        </div>
                        <button type="submit" name="update" class="btn btn-primary mt-2">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function editComment(id, comment) {
            document.getElementById('comment_id').value = id;
            document.getElementById('updated_comment').value = comment;
            var editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
