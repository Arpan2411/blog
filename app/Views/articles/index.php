<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Articles - My Medium Clone</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 2rem auto; padding: 1rem; color: #333; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 2px solid #000; padding-bottom: 1rem; }
        .create-btn { background: #000; color: #fff; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; }
        .article-card { margin-bottom: 2rem; }
        .article-card h2 { margin: 0 0 0.5rem 0; }
        .article-card h2 a { color: #000; text-decoration: none; }
        .article-card h2 a:hover { text-decoration: underline; }
        .meta { color: #666; font-size: 0.9rem; margin-bottom: 0.5rem; }
        .excerpt { line-height: 1.5; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Latest Articles</h1>
        <a href="/article/create" class="create-btn">Write a Post</a>
    </div>

    <?php if (empty($articles)): ?>
        <p>No articles found. Start writing!</p>
    <?php else: ?>
        <?php foreach ($articles as $post): ?>
            <div class="article-card">
                <h2>
                    <a href="/article/<?php echo htmlspecialchars($post['slug']); ?>">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </a>
                </h2>
                <div class="meta">
                    By <?php echo htmlspecialchars($post['author']); ?> on <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                </div>
                <div class="excerpt">
                    <?php echo htmlspecialchars(substr($post['content'], 0, 150)) . '...'; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</body>
</html>