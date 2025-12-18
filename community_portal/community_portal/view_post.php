<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: login.php');
include 'config.php';

$post_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch post
$post_stmt = $pdo->prepare("
    SELECT p.*, u.username, c.name AS cat_name 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ?
");
$post_stmt->execute([$post_id]);
$post = $post_stmt->fetch();

// Add comment if submitted
if ($_POST && isset($_POST['comment'])) {
    $content = trim($_POST['comment']);
    $stmt = $pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->execute([$post_id, $user_id, $content]);
    header("Location: view_post.php?id=$post_id");
}

// Fetch comments
$comm_stmt = $pdo->prepare("
    SELECT c.*, u.username 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at ASC
");
$comm_stmt->execute([$post_id]);
$comments = $comm_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Post - Student Portal</title>
    <style>
        /* Global styles */
        body {
            font-family: 'Arial', sans-serif;
            background: #1a1a1a url('images/tech-bg.jpg') no-repeat center/cover fixed;
            margin: 0;
            color: #333;
            line-height: 1.6;
        }

        /* Main container */
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.95); /* Semi-transparent for readability */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        /* Header */
        h2 {
            color: #222;
            font-size: 1.8em;
            margin-bottom: 15px;
        }
        h3, h4 {
            color: #222;
            font-size: 1.5em;
            margin: 20px 0 10px;
        }

        /* Post content */
        .post {
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .post p {
            margin: 10px 0;
            color: #555;
        }
        .post .meta {
            font-size: 0.9em;
            color: #777;
        }

        /* Comments section */
        .comment {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
            border-radius: 5px;
        }
        .comment strong {
            color: #222;
        }
        .comment .meta {
            font-size: 0.85em;
            color: #777;
        }

        /* Comment form */
        form {
            display: flex;
            flex-direction: column;
        }
        textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
            resize: vertical;
            min-height: 80px;
        }
        textarea:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }
        button {
            background: #007bff;
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover {
            background: #0056b3;
        }

        /* Links */
        a {
            color: #007bff;
            text-decoration: none;
            font-size: 0.9em;
        }
        a:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 20px;
            }
            h2, h3, h4 {
                font-size: 1.5em;
            }
            .post, .comment {
                padding: 15px;
            }
            textarea, button {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo htmlspecialchars($post['title']); ?></h2>
        <div class="post">
            <p class="meta">By: <?php echo htmlspecialchars($post['username']); ?> in <?php echo htmlspecialchars($post['cat_name']); ?> - <?php echo $post['created_at']; ?></p>
            <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
        </div>
        
        <h3>Comments</h3>
        <?php if (empty($comments)): ?>
            <p>No comments yet.</p>
        <?php else: ?>
            <?php foreach ($comments as $comm): ?>
                <div class="comment">
                    <strong><?php echo htmlspecialchars($comm['username']); ?>:</strong> 
                    <p><?php echo nl2br(htmlspecialchars($comm['content'])); ?></p>
                    <p class="meta"><?php echo $comm['created_at']; ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <h4>Add Comment</h4>
        <form method="POST">
            <textarea name="comment" rows="4" placeholder="Your thoughts..." required></textarea>
            <button type="submit">Comment</button>
        </form>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>