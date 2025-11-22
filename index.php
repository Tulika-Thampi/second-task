<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Fetch all posts
$result = $conn->query("SELECT posts.*, users.username FROM posts 
                        JOIN users ON posts.user_id = users.id 
                        ORDER BY posts.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Blog Posts</h1>
            <p>Share your thoughts with the world</p>
        </div>
        
        <div class="user-info">
            Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
        </div>
        
        <div class="nav">
            <a href="create.php">Create New Post</a>
            <a href="logout.php">Logout</a>
        </div>
        
        <?php if ($result->num_rows > 0): ?>
            <?php while ($post = $result->fetch_assoc()): ?>
                <div class="post-card">
                    <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                    <div class="post-meta">
                        By <?php echo htmlspecialchars($post['username']); ?> 
                        on <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                    
                    <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
                        <div class="post-actions">
                            <a href="edit.php?id=<?php echo $post['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                            <a href="delete.php?id=<?php echo $post['id']; ?>" class="btn btn-small btn-delete" 
                               onclick="return confirm('Are you sure you want to delete this post?')">Delete</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <h3>No posts yet</h3>
                <p>Be the first to create a post!</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>