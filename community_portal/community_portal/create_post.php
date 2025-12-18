<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: login.php');
include 'config.php';

$error = '';
$success = '';

if ($_POST) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category_id = (int)$_POST['category_id'];
    $user_id = $_SESSION['user_id'];

    // Validate inputs
    if (empty($title) || empty($content) || !$category_id) {
        $error = "All fields are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, user_id, category_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $content, $user_id, $category_id]);
            $success = "Idea shared successfully!";
            header('Refresh: 2; URL=dashboard.php'); // Redirect after 2 seconds
        } catch (PDOException $e) {
            $error = "Failed to share idea: " . $e->getMessage();
        }
    }
}

// Fetch categories
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share Idea - Student Portal</title>
    <style>
        /* Global styles */
        body {
            font-family: 'Arial', sans-serif;
            background: #1a1a1a url('images/tech-bg.jpg') no-repeat center/cover fixed;
            margin: 0;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Form container */
        .form-container {
            max-width: 600px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95); /* Semi-transparent for readability */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        /* Header */
        h2 {
            color: #222;
            font-size: 1.8em;
            margin-bottom: 20px;
        }

        /* Form inputs */
        form {
            display: flex;
            flex-direction: column;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            box-sizing: border-box;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Submit button */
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

        /* Error and success messages */
        .error {
            color: #dc3545;
            font-size: 0.9em;
            margin: 10px 0;
        }
        .success {
            color: #28a745;
            font-size: 0.9em;
            margin: 10px 0;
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
        @media (max-width: 480px) {
            .form-container {
                margin: 20px;
                padding: 20px;
            }
            h2 {
                font-size: 1.5em;
            }
            input, textarea, select, button {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Share Your Idea</h2>
        <?php if ($error) echo "<p class='error'>$error</p>"; ?>
        <?php if ($success) echo "<p class='success'>$success</p>"; ?>
        <form method="POST">
            <input type="text" name="title" placeholder="Idea Title (e.g., AI in Education)" required>
            <select name="category_id" required>
                <option value="">Select a Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="content" rows="6" placeholder="Describe your idea (e.g., how AI can personalize learning...)" required></textarea>
            <button type="submit">Share Idea</button>
        </form>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>