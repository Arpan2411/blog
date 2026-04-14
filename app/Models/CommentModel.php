<?php
// app/Models/CommentModel.php

require_once BASE_PATH . '/app/Core/Database.php';

class CommentModel {
    protected $db;

    public function __construct() {
        $config = require BASE_PATH . '/config/database.php';
        $this->db = new Database($config);
    }

    // 1. Fetch all comments for a specific post, joined with the user's name
    public function getByPostId($postId) {
        $sql = "SELECT c.*, u.name as user_name 
                FROM comments c 
                JOIN users u ON c.user_id = u.id 
                WHERE c.post_id = :post_id 
                ORDER BY c.created_at ASC"; // Oldest comments first
        
        $statement = $this->db->query($sql, ['post_id' => $postId]);
        return $statement->fetchAll();
    }

    // 2. Save a new comment (or reply)
    public function create($data) {
        $sql = "INSERT INTO comments (post_id, user_id, parent_id, content) 
                VALUES (:post_id, :user_id, :parent_id, :content)";
        
        $this->db->query($sql, [
            'post_id' => $data['post_id'],
            'user_id' => $data['user_id'],
            'parent_id' => $data['parent_id'], // Will be NULL for top-level comments
            'content' => $data['content']
        ]);
    }
}