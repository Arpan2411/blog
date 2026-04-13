<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Article</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 600px; margin: 2rem auto; padding: 1rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        
        /* Button Styles */
        button { padding: 0.75rem 1.5rem; background: #000; color: #fff; border: none; border-radius: 4px; cursor: pointer; transition: 0.2s; }
        button:hover { background: #333; }
        
        /* New: Disabled Button Style */
        button:disabled { background: #ccc; color: #666; cursor: not-allowed; }
        
        .cancel { text-decoration: none; color: #666; margin-left: 1rem; }
    </style>
</head>
<body>

    <h1>Edit Post</h1>
    
    <form id="edit-form" action="/article/update" method="POST">
        
        <input type="hidden" name="slug" value="<?php echo htmlspecialchars($slug); ?>">

        <div class="form-group">
            <label for="title">Article Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
        </div>

        <div class="form-group">
            <label for="author">Author Name</label>
            <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($author); ?>" required>
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($content); ?></textarea>
        </div>

        <button type="submit" id="update-btn" disabled>Update Article</button>
        <a href="/article/<?php echo htmlspecialchars($slug); ?>" class="cancel">Cancel</a>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('edit-form');
            const updateBtn = document.getElementById('update-btn');
            
            // Grab all the input fields we want to monitor
            const inputs = form.querySelectorAll('input[type="text"], textarea');

            // 1. Store the exact initial values when the page loads
            const initialValues = {};
            inputs.forEach(input => {
                initialValues[input.id] = input.value;
            });

            // 2. Function to check if anything has changed
            const checkForChanges = () => {
                let isChanged = false;

                // Loop through inputs and compare current value to initial value
                inputs.forEach(input => {
                    if (input.value !== initialValues[input.id]) {
                        isChanged = true;
                    }
                });

                // 3. Enable or disable the button based on the result
                if (isChanged) {
                    updateBtn.disabled = false; // Enable the button
                } else {
                    updateBtn.disabled = true;  // Keep it disabled
                }
            };

            // 4. Attach an 'input' event listener to every field
            // 'input' fires instantly on every keystroke, unlike 'change' which waits for you to click away
            inputs.forEach(input => {
                input.addEventListener('input', checkForChanges);
            });
        });
    </script>
</body>
</html>