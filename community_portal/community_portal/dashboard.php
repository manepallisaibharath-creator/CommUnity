<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: login.php');
include 'config.php';

// Fetch categories with post counts
$cat_stmt = $pdo->query("
    SELECT c.id, c.name, c.description, COUNT(p.id) as post_count 
    FROM categories c 
    LEFT JOIN posts p ON c.id = p.category_id 
    GROUP BY c.id, c.name, c.description 
    ORDER BY c.name
");
$categories = $cat_stmt->fetchAll();

// Determine selected category for filtering
$selected_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$where_clause = $selected_cat ? "WHERE p.category_id = ?" : "";
$bindings = $selected_cat ? [$selected_cat] : [];

// Fetch posts
$post_stmt = $pdo->prepare("
    SELECT p.*, u.username, c.name AS cat_name 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    JOIN categories c ON p.category_id = c.id 
    $where_clause 
    ORDER BY p.created_at DESC
");
$post_stmt->execute($bindings);
$posts = $post_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Portal</title>
    <style>
        /* Global styles */
        body {
            font-family: 'Arial', sans-serif;
            background: #1a1a1a url('images/tech-bg.jpg') no-repeat center/cover fixed;
            margin: 0;
            color: #333;
            line-height: 1.6;
        }

        /* Container for main content */
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.95); /* Semi-transparent for readability */
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        /* Header styling */
        h2 {
            color: #222;
            font-size: 1.8em;
            margin-bottom: 20px;
            text-align: center;
        }
        h2 a {
            color: #007bff;
            margin: 0 10px;
            text-decoration: none;
            font-weight: 500;
        }
        h2 a:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        /* Category section */
        h3 {
            color: #222;
            font-size: 1.5em;
            margin: 20px 0 10px;
        }
        .categories {
            margin: 15px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .categories a {
            display: inline-block;
            margin: 5px 10px 5px 0;
            padding: 5px 10px;
            color: #007bff;
            text-decoration: none;
            border-radius: 3px;
            transition: background 0.3s;
        }
        .categories a:hover {
            background: #e9ecef;
            text-decoration: none;
        }
        .categories .selected {
            background: #007bff;
            color: #fff;
            font-weight: bold;
        }

        /* Post styling */
        .post {
            background: #fff;
            border: 1px solid #ddd;
            margin: 15px 0;
            padding: 20px;
            border-radius: 8px;
            transition: box-shadow 0.3s;
        }
        .post:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .post h4 {
            margin: 0 0 10px;
            font-size: 1.3em;
        }
        .post h4 a {
            color: #222;
            text-decoration: none;
        }
        .post h4 a:hover {
            color: #007bff;
        }
        .post p {
            margin: 5px 0;
            color: #555;
        }
        .post .meta {
            font-size: 0.9em;
            color: #777;
        }

        /* No posts message */
        .no-posts {
            text-align: center;
            color: #555;
            font-style: italic;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                margin: 20px;
                padding: 15px;
            }
            h2 {
                font-size: 1.5em;
            }
            .categories a {
                display: block;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['username']; ?>! 
            <a href="create_post.php">Share Idea</a> | 
            <a href="logout.php">Logout</a>
        </h2>

        <!-- Category Filter -->
        <h3>Categories</h3>
        <div class="categories">
            <a href="dashboard.php" class="<?php echo $selected_cat == 0 ? 'selected' : ''; ?>">All Categories</a>
            <?php foreach ($categories as $cat): ?>
                <a href="dashboard.php?cat=<?php echo $cat['id']; ?>" 
                   class="<?php echo $selected_cat == $cat['id'] ? 'selected' : ''; ?>">
                   <?php echo htmlspecialchars($cat['name']); ?> (<?php echo $cat['post_count']; ?>)
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Posts -->
        <h3><?php echo $selected_cat ? 'Posts in ' . htmlspecialchars($categories[array_search($selected_cat, array_column($categories, 'id'))]['name']) : 'Recent Posts'; ?></h3>
        <?php if (empty($posts)): ?>
            <p class="no-posts">No posts found in this category.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <h4><a href="view_post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h4>
                    <p class="meta">By: <?php echo htmlspecialchars($post['username']); ?> in <?php echo htmlspecialchars($post['cat_name']); ?> - <?php echo $post['created_at']; ?></p>
                    <p><?php echo substr(htmlspecialchars($post['content']), 0, 100); ?>...</p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>