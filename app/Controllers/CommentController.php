<?php
// app/Controllers/CommentController.php

require_once BASE_PATH . '/app/Core/Controller.php';
require_once BASE_PATH . '/app/Models/CommentModel.php';

class CommentController extends Controller {
    
    // app/Controllers/CommentController.php

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Check if logged in, send 401 error for JS to catch
            if (!isset($_SESSION['user_id'])) {
                http_response_code(401);
                echo json_encode(['error' => 'You must be logged in.']);
                exit;
            }

            $postId = $_POST['post_id'];
            $content = trim($_POST['content']);
            $parentId = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;

            if (!empty($content)) {
                $commentModel = new CommentModel();
                $commentModel->create([
                    'post_id' => $postId,
                    'user_id' => $_SESSION['user_id'],
                    'parent_id' => $parentId,
                    'content' => $content
                ]);

                // We sanitize the content here before sending it back to the browser
                // to prevent XSS attacks when we inject it into the HTML
                $safeContent = nl2br(htmlspecialchars($content));

                // Send back a JSON success response with the new comment data
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'user_name' => $_SESSION['user_name'], // Get name from session
                    'content' => $safeContent,
                    'parent_id' => $parentId
                ]);
                exit;
            }
        }
    }
}