<?php
// app/Models/UpvoteModel.php

require_once BASE_PATH . '/app/Core/Database.php';

class UpvoteModel {
    protected $db;

    public function __construct() {
        $config = require BASE_PATH . '/config/database.php';
        $this->db = new Database($config);
    }

    // 1. Get total upvotes for a post
    public function getCount($postId) {
        $sql = "SELECT COUNT(*) as total FROM upvotes WHERE post_id = :post_id";
        $statement = $this->db->query($sql, ['post_id' => $postId]);
        $result = $statement->fetch();
        return $result['total'];
    }

    // 2. Check if a specific user already voted
    public function hasUpvoted($userId, $postId) {
        $sql = "SELECT * FROM upvotes WHERE user_id = :user_id AND post_id = :post_id LIMIT 1";
        $statement = $this->db->query($sql, [
            'user_id' => $userId, 
            'post_id' => $postId
        ]);
        return $statement->fetch() ? true : false;
    }

    // 3. Toggle the vote (Add if not exists, remove if it does)
    public function toggle($userId, $postId) {
        if ($this->hasUpvoted($userId, $postId)) {
            // They already voted, so remove it (Unlike)
            $sql = "DELETE FROM upvotes WHERE user_id = :user_id AND post_id = :post_id";
        } else {
            // They haven't voted, so add it (Like)
            $sql = "INSERT INTO upvotes (user_id, post_id) VALUES (:user_id, :post_id)";
        }
        $this->db->query($sql, ['user_id' => $userId, 'post_id' => $postId]);
    }
}