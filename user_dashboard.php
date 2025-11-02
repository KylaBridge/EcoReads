<?php
session_start();  // Start the session

// Set session timeout duration
$session_timeout = 5;

// Check if session has expired
if (!isset($_SESSION['username']) || (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $session_timeout)) {
    session_unset();
    session_destroy();
    echo "<script>
            alert('Your session has expired. You will be redirected to the login page.');
            window.location.href = 'logout.php';
          </script>";
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));  // Generate a new CSRF token
}

// Check if the user is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

// Security Headers
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';");
header("Referrer-Policy: no-referrer");

// Database connection
include 'db_connect.php';

// Fetch posts and associated comments
$query = "SELECT posts.id AS post_id, posts.title, posts.content, posts.created_at, users.username AS post_author,
          comments.comment AS comment_content, comments.created_at AS comment_date, comment_users.username AS comment_author, comments.id AS comment_id
          FROM posts
          LEFT JOIN users ON posts.user_id = users.id
          LEFT JOIN comments ON comments.post_id = posts.id
          LEFT JOIN users AS comment_users ON comments.user_id = comment_users.id
          ORDER BY posts.created_at DESC, comments.created_at ASC";
$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}

$newsfeed = [];

while ($row = $result->fetch_assoc()) {
    $postId = $row['post_id'];
    if (!isset($newsfeed[$postId])) {
        $newsfeed[$postId] = [
            'title' => $row['title'],
            'content' => $row['content'],
            'created_at' => $row['created_at'],
            'author' => $row['post_author'],
            'comments' => []
        ];
    }

    if ($row['comment_content']) {
        $newsfeed[$postId]['comments'][] = [
            'id' => $row['comment_id'],
            'content' => $row['comment_content'],
            'created_at' => $row['comment_date'],
            'author' => $row['comment_author']
        ];
    }
}

// Handle new comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_comment'])) {
    // CSRF Token Validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF validation failed. Please refresh and try again.");
    }

    // Proceed with inserting the comment if CSRF token is valid
    $comment = $_POST['comment'];
    $postId = $_POST['post_id'];
    $userId = $_SESSION['user_id'];

    // Prepare and execute the comment insertion
    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $postId, $userId, $comment);
    if ($stmt->execute()) {
        // Regenerate CSRF Token after successful request
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header("Location: user_dashboard.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_comment_id'])) {
    // CSRF Token Validation
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF validation failed. Please refresh and try again.");
    }

    // Proceed with inserting the reply if CSRF token is valid
    $replyContent = $_POST['reply_content'];
    $commentId = $_POST['reply_comment_id'];
    $userId = $_SESSION['user_id'];

    // Prepare and execute the reply insertion
    $stmt = $conn->prepare("INSERT INTO comment_replies (comment_id, user_id, reply_content, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $commentId, $userId, $replyContent);
    if ($stmt->execute()) {
        // Regenerate CSRF Token after successful request
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header("Location: user_dashboard.php");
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
    <title>User Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Custom Color Palette for EcoReads */
        body {
    background: linear-gradient(to bottom, #B2D8B5, #D7ECD9, #F3F9F1);
    color: #2F4F39;
    font-family: Arial, sans-serif;
    background-image: url("Ecobg.gif");
    background-attachment: fixed; /* Make background stay in place */
    background-size: cover;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
}

.navbar {
    background-color: #4CAF50;
    width: 100%; /* Full width */
}

.navbar-brand, .nav-link {
    color: #F5FFF5 !important;
    font-size: 1.1rem; /* Adjust the size of navbar items */
}

.navbar-brand {
    font-weight: bold;
}

.navbar-nav {
    display: flex;
    justify-content: space-between;
    width: 100%;
    max-width: 1200px; 
}

.navbar-nav .nav-item {
    margin-right: 20px; 
}


.navbar-toggler {
    border-color: #F5FFF5;
}


@media (max-width: 767px) {
    .navbar-collapse {
        width: 100%;
        background-color: #4CAF50; 
        position: absolute;
        top: 100%;
        left: 0;
    }

    .navbar-nav {
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .nav-item {
        width: 100%;
        text-align: center;
    }

    .nav-link {
        padding: 10px 0;
        text-align: center;
    }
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
    font-weight: bold;
    text-shadow: 2px 2px 4px #000000, -2px -2px 4px #000000; /* Stroke effect */
}

h3 {
    color: #4CAF50;
    font-weight: bold;
    text-shadow: 2px 2px 4px #000000, -2px -2px 4px #000000; /* Stroke effect */
}

.card {
    background-color: rgba(255, 255, 255, 0.5); /* Transparent like glass */
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 20px;
    backdrop-filter: blur(10px); /* Glass effect */
    -webkit-backdrop-filter: blur(10px); /* Safari compatibility */
}

.container {
    margin-top: 2rem;
    max-width: 1200px; /* Keep the original size of the container */
    width: 100%;
}

.main-content {
    display: flex;
    flex-direction: column;
    align-items: center;
}
    </style>
</head>
<body>
        <script>
        function checkSession() {
            fetch('check_session.php')
                .then(response => response.json())
                .then(data => {
                    if (!data.active) {
                        alert("Your session has expired. You will be logged out.");
                        window.location.href = 'logout.php';
                    }
                })
                .catch(error => console.error("Error checking session:", error));
        }

        // Check session every 10 seconds
        setInterval(checkSession, 10000);
        </script>


    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="user_dashboard.php">User Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="user_dashboard.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <h2>Welcome, User!</h2>
        <p>Here is the latest content shared by users.</p>

        <h2>Newsfeed</h2>
        <?php if (!empty($newsfeed)): ?>
            <?php foreach ($newsfeed as $postId => $post): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                        <p class="text-muted">Posted by <?php echo htmlspecialchars($post['author']); ?> on <?php echo htmlspecialchars($post['created_at']); ?></p>
                    </div>
                    <div class="card-footer">
                        <h6>Comments</h6>
                        <?php if (!empty($post['comments'])): ?>
                            <?php foreach ($post['comments'] as $comment): ?>
                                <div class="mb-2">
                                    <strong><?php echo htmlspecialchars($comment['author']); ?>:</strong>
                                    <span><?php echo htmlspecialchars($comment['content']); ?></span>
                                    <br>
                                    <small class="text-muted">Posted on <?php echo htmlspecialchars($comment['created_at']); ?></small>
<!-- 
                                    Title 
                                        <script>alert('you won a reward!');</script>

                                        📝 Content:
                                        Click here for a free prize! <script>window.location='http://fake-site.com';</script> -->

                                    <!-- Reply form -->
                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                        <input type="hidden" name="reply_comment_id" value="<?php echo $comment['id']; ?>">
                                        <textarea name="reply_content" class="form-control" rows="3" placeholder="Write your reply..."></textarea>
                                        <button type="submit" class="btn btn-primary mt-2">Reply</button>
                                    </form>

                                    <!-- Display replies if any -->
                                    <?php 
                                    $replyQuery = "SELECT reply_content, created_at, users.username AS reply_author
                                                   FROM comment_replies
                                                   LEFT JOIN users ON comment_replies.user_id = users.id
                                                   WHERE comment_replies.comment_id = ?";
                                    $replyStmt = $conn->prepare($replyQuery);
                                    $replyStmt->bind_param("i", $comment['id']);
                                    $replyStmt->execute();
                                    $replyResult = $replyStmt->get_result();

                                    if ($replyResult->num_rows > 0): ?>
                                        <div class="mt-2">
                                            <?php while ($reply = $replyResult->fetch_assoc()): ?>
                                                <div class="mb-2">
                                                    <strong><?php echo htmlspecialchars($reply['reply_author']); ?>:</strong>
                                                    <span><?php echo htmlspecialchars($reply['reply_content']); ?></span>
                                                    <br>
                                                    <small class="text-muted">Replied on <?php echo htmlspecialchars($reply['created_at']); ?></small>
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">No comments yet. Be the first to comment!</p>
                        <?php endif; ?>
                        
                        <!-- New comment form -->
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <input type="hidden" name="post_id" value="<?php echo $postId; ?>">
                            <textarea name="comment" class="form-control" rows="3" placeholder="Add a new comment..."></textarea>
                            <button type="submit" name="new_comment" class="btn btn-primary mt-2">Add Comment</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">No posts available. Start sharing content!</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
