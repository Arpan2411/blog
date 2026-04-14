<?php
// app/Controllers/UpvoteController.php

require_once BASE_PATH . '/app/Core/Controller.php';
require_once BASE_PATH . '/app/Models/UpvoteModel.php';

class UpvoteController extends Controller {
    
    // app/Controllers/UpvoteController.php

    public function toggle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // If they aren't logged in, send an error code that JavaScript can understand
            if (!isset($_SESSION['user_id'])) {
                http_response_code(401); // 401 means Unauthorized
                echo json_encode(['error' => 'You must be logged in.']);
                exit;
            }

            $postId = $_POST['post_id'];
            $userId = $_SESSION['user_id'];

            $upvoteModel = new UpvoteModel();
            $upvoteModel->toggle($userId, $postId);

            // --- THE NEW LOGIC ---
            // Instead of redirecting, grab the updated data from the database
            $newCount = $upvoteModel->getCount($postId);
            $hasUpvoted = $upvoteModel->hasUpvoted($userId, $postId);

            // Tell the browser we are sending back JSON, then output the data
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'count' => $newCount,
                'hasUpvoted' => $hasUpvoted
            ]);
            exit; 
        }
    }
}