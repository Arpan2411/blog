<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - A Blog Application</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; line-height: 1.6; max-width: 800px; margin: 0 auto; padding: 2rem; color: #333; }
        h1 { font-size: 2.5rem; margin-bottom: 0.5rem; }
        .meta { color: #666; font-size: 0.9rem; margin-bottom: 2rem; border-bottom: 1px solid #eaeaea; padding-bottom: 1rem; }
        .content { font-size: 1.1rem; }
    </style>
</head>
<body>

    <article>
        <h1><?php echo $title; ?></h1>
        
        <div class="meta">
            <p>Written by <strong><?php echo htmlspecialchars($author); ?></strong> on <?php echo $created_at; ?></p>
            
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id): ?>
                <div style="margin-top: 1rem; display: flex; align-items: center; gap: 1rem;">
                    
                    <a href="/article/<?php echo htmlspecialchars($slug); ?>/edit" style="color: blue; text-decoration: none;">✏️ Edit this post</a>
                    
                    <form action="/article/delete" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this article?');">
                        <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug); ?>">
                        <button type="submit" style="background: red; color: white; border: none; padding: 0.3rem 0.6rem; border-radius: 4px; cursor: pointer;">🗑️ Delete Post</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div class="content">
            <p><?php echo $content; ?></p>
        </div>
    </article>

</body>
</html>