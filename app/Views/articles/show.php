<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($article['title']); ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 2rem auto; padding: 1rem; line-height: 1.6; }
        .meta { color: #666; font-size: 0.9rem; padding-bottom: 1rem; border-bottom: 1px solid #ccc; margin-bottom: 2rem; }
        
        /* Comment Styles */
        .comments-section { margin-top: 4rem; border-top: 2px solid #000; padding-top: 2rem; }
        .comment-box { border: 1px solid #eee; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; background: #f9f9f9; }
        .comment-meta { font-size: 0.85rem; color: #555; margin-bottom: 0.5rem; font-weight: bold; }
        
        /* This indents replies automatically! */
        .reply { margin-left: 3rem; border-left: 3px solid #ccc; background: #fff; }
        
        .comment-form { margin-bottom: 2rem; }
        textarea { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; margin-bottom: 0.5rem; box-sizing: border-box; }
        button { background: #000; color: #fff; padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; }
        .reply-btn { background: transparent; color: blue; text-decoration: underline; padding: 0; font-size: 0.9rem; margin-top: 0.5rem; }

        /* Engagement Bar Styles */
        .engagement-bar { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee; margin-top: 2rem; }
        .upvote-form button { background: #fff; border: 2px solid #000; color: #000; font-weight: bold; padding: 0.5rem 1rem; border-radius: 20px; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; }
        .upvote-form button.voted { background: #000; color: #fff; }
        .share-links a { text-decoration: none; padding: 0.5rem 1rem; background: #f0f0f0; border-radius: 4px; color: #333; font-size: 0.9rem; margin-left: 0.5rem; }
        .share-links a:hover { background: #e0e0e0; }

        /* Share Modal Styles */
        .modal-overlay {
            display: none; /* Hidden by default */
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            align-items: center; justify-content: center;
            z-index: 1000;
        }
        .modal-content {
            background: #fff; padding: 2rem; border-radius: 8px; width: 90%; max-width: 400px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; position: relative;
        }
        .close-modal {
            position: absolute; top: 10px; right: 15px; cursor: pointer;
            font-size: 1.5rem; color: #666; border: none; background: none;
        }
        .copy-group {
            display: flex; margin-top: 1rem;
        }
        .copy-group input {
            flex: 1; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px 0 0 4px;
            background: #f9f9f9; color: #555;
        }
        .copy-group button {
            border-radius: 0 4px 4px 0; margin-left: -1px; white-space: nowrap;
        }
    </style>
</head>
<body>

    <h1><?php echo htmlspecialchars($article['title']); ?></h1>
    <div class="meta">
        Written by <strong><?php echo htmlspecialchars($article['author']); ?></strong> 
        
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $article['user_id']): ?>
            | <a href="/article/<?php echo htmlspecialchars($article['slug']); ?>/edit">Edit</a>
        <?php endif; ?>
    </div>
    <div class="content">
        <p><?php echo nl2br(htmlspecialchars($article['content'])); ?></p>
    </div>

    <?php 
        // Dynamically get the current URL for sharing
        $currentUrl = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; 
        // $encodedUrl = urlencode($currentUrl);
        // $encodedTitle = urlencode($article['title']);
    ?>
    
    <div class="engagement-bar">
        
        <form action="/upvote/toggle" method="POST" class="upvote-form" style="margin: 0;">
            <input type="hidden" name="post_id" value="<?php echo $article['id']; ?>">
            <input type="hidden" name="slug" value="<?php echo htmlspecialchars($article['slug']); ?>">
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <button type="submit" class="<?php echo $hasUpvoted ? 'voted' : ''; ?>">
                    👍 <?php echo $upvoteCount; ?> <?php echo $upvoteCount == 1 ? 'Vote' : 'Votes'; ?>
                </button>
            <?php else: ?>
                <button type="button" onclick="window.location.href='/login'">
                    👍 <?php echo $upvoteCount; ?> Votes
                </button>
            <?php endif; ?>
        </form>

        <div class="share-links">
            <button type="button" id="open-share-modal" style="background: #f0f0f0; color: #333; border: 1px solid #ccc;">
                🔗 Share Post
            </button>
        </div>
    </div>

    <div class="modal-overlay" id="share-modal">
        <div class="modal-content">
            <button class="close-modal" id="close-share-modal">&times;</button>
            <h3 style="margin-top: 0;">Share this article</h3>
            <p style="color: #666; font-size: 0.9rem;">Copy the link below to share with your friends.</p>
            
            <div class="copy-group">
                <input type="text" id="share-url" value="<?php echo htmlspecialchars($currentUrl); ?>" readonly>
                <button type="button" id="copy-btn">Copy</button>
            </div>
            
            <div id="copy-success" style="display: none; color: green; font-size: 0.85rem; margin-top: 0.5rem;">
                Link copied to clipboard!
            </div>
        </div>
    </div>

    <div class="comments-section">
        <h2>Comments</h2>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="/comment/store" method="POST" class="comment-form ajax-comment-form">
                <input type="hidden" name="post_id" value="<?php echo $article['id']; ?>">
                <input type="hidden" name="slug" value="<?php echo htmlspecialchars($article['slug']); ?>">
                <input type="hidden" name="parent_id" value=""> <textarea name="content" rows="3" placeholder="Leave a comment..." required></textarea>
                <button type="submit">Post Comment</button>
            </form>
        <?php else: ?>
            <p><a href="/login">Log in</a> to leave a comment.</p>
        <?php endif; ?>

        <?php 
        // Quick helper function to separate top-level comments from replies
        $topLevelComments = array_filter($comments, fn($c) => $c['parent_id'] === null);
        $replies = array_filter($comments, fn($c) => $c['parent_id'] !== null);
        ?>

        <?php foreach ($topLevelComments as $comment): ?>
            <div class="comment-box">
                <div class="comment-meta"><?php echo htmlspecialchars($comment['user_name']); ?> said:</div>
                <div class="comment-content"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <button class="reply-btn" onclick="document.getElementById('reply-form-<?php echo $comment['id']; ?>').style.display='block'">Reply</button>
                    
                    <form id="reply-form-<?php echo $comment['id']; ?>" action="/comment/store" method="POST" style="display:none; margin-top: 1rem;" class="ajax-comment-form">
                        <input type="hidden" name="post_id" value="<?php echo $article['id']; ?>">
                        <input type="hidden" name="slug" value="<?php echo htmlspecialchars($article['slug']); ?>">
                        <input type="hidden" name="parent_id" value="<?php echo $comment['id']; ?>"> <textarea name="content" rows="2" placeholder="Write a reply..." required></textarea>
                        <button type="submit" style="background: #555;">Post Reply</button>
                    </form>
                <?php endif; ?>
            </div>

            <?php foreach ($replies as $reply): ?>
                <?php if ($reply['parent_id'] == $comment['id']): ?>
                    <div class="comment-box reply">
                        <div class="comment-meta">↳ <?php echo htmlspecialchars($reply['user_name']); ?> replied:</div>
                        <div class="comment-content"><?php echo nl2br(htmlspecialchars($reply['content'])); ?></div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>

        <?php endforeach; ?>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const upvoteForm = document.querySelector('.upvote-form');
            
            if (upvoteForm) {
                upvoteForm.addEventListener('submit', function(e) {
                    // 1. THIS IS THE MAGIC LINE! It stops the page from reloading.
                    e.preventDefault(); 
                    
                    const form = this;
                    const btn = form.querySelector('button');
                    
                    // 2. Package up the form data (post_id, slug, etc.)
                    const formData = new FormData(form);

                    // 3. Send the data to our PHP controller in the background
                    fetch('/upvote/toggle', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        // If PHP sent a 401 Unauthorized error, redirect them to login manually
                        if (response.status === 401) {
                            window.location.href = '/login';
                            throw new Error('Not logged in');
                        }
                        return response.json(); // Convert the PHP JSON string into a JS object
                    })
                    .then(data => {
                        // 4. Update the UI dynamically without reloading!
                        if (data.success) {
                            // Update the text to say "X Votes"
                            btn.innerHTML = `👍 ${data.count} ${data.count === 1 ? 'Vote' : 'Votes'}`;
                            
                            // Add or remove the black background styling
                            if (data.hasUpvoted) {
                                btn.classList.add('voted');
                            } else {
                                btn.classList.remove('voted');
                            }
                        }
                    })
                    .catch(error => console.error('Error:', error));
                });
            }
        });
        const commentForms = document.querySelectorAll('.ajax-comment-form');
            
            commentForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault(); // Stop the page refresh!
                    
                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerText;
                    
                    // Temporarily change button text so the user knows it's loading
                    submitBtn.innerText = "Posting...";
                    submitBtn.disabled = true;

                    fetch('/comment/store', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (response.status === 401) {
                            window.location.href = '/login';
                            throw new Error('Not logged in');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // 1. Clear the text area and reset the button
                            this.reset();
                            submitBtn.innerText = originalBtnText;
                            submitBtn.disabled = false;

                            // 2. Build the new HTML for the comment
                            let newCommentHtml = '';
                            
                            if (data.parent_id === null) {
                                // It is a top-level comment
                                newCommentHtml = `
                                    <div class="comment-box">
                                        <div class="comment-meta">${data.user_name} said (Just now):</div>
                                        <div class="comment-content">${data.content}</div>
                                    </div>
                                `;
                                // Attach it to the very bottom of the comments section
                                document.querySelector('.comments-section').insertAdjacentHTML('beforeend', newCommentHtml);
                            } else {
                                // It is a reply
                                newCommentHtml = `
                                    <div class="comment-box reply">
                                        <div class="comment-meta">↳ ${data.user_name} replied (Just now):</div>
                                        <div class="comment-content">${data.content}</div>
                                    </div>
                                `;
                                // Attach it directly underneath the parent comment box!
                                // this.closest('.comment-box') finds the parent comment container
                                this.closest('.comment-box').insertAdjacentHTML('afterend', newCommentHtml);
                                
                                // Hide the reply form again
                                this.style.display = 'none';
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        submitBtn.innerText = "Error!";
                    });
                });
            });

            // --- SHARE MODAL SYSTEM ---
            const shareModal = document.getElementById('share-modal');
            const openModalBtn = document.getElementById('open-share-modal');
            const closeModalBtn = document.getElementById('close-share-modal');
            const copyBtn = document.getElementById('copy-btn');
            const shareUrlInput = document.getElementById('share-url');
            const copySuccessMsg = document.getElementById('copy-success');

            // 1. Open the modal
            openModalBtn.addEventListener('click', () => {
                shareModal.style.display = 'flex';
            });

            // 2. Close the modal when clicking the 'X'
            closeModalBtn.addEventListener('click', () => {
                shareModal.style.display = 'none';
                copySuccessMsg.style.display = 'none'; // Reset message
                copyBtn.innerText = 'Copy'; // Reset button text
            });

            // 3. Close the modal if they click the dark background outside the box
            shareModal.addEventListener('click', (e) => {
                if (e.target === shareModal) {
                    shareModal.style.display = 'none';
                    copySuccessMsg.style.display = 'none';
                    copyBtn.innerText = 'Copy';
                }
            });

            // 4. Copy to Clipboard logic using the modern Navigator API
            copyBtn.addEventListener('click', () => {
                // Select the text inside the input
                shareUrlInput.select();
                shareUrlInput.setSelectionRange(0, 99999); // For mobile devices

                // Write it to the clipboard
                navigator.clipboard.writeText(shareUrlInput.value)
                    .then(() => {
                        // Show success feedback
                        copyBtn.innerText = 'Copied!';
                        copySuccessMsg.style.display = 'block';
                    })
                    .catch(err => {
                        console.error('Failed to copy text: ', err);
                    });
            });
    </script>
</body>
</html>