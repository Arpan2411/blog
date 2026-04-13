<?php
// app/Models/ArticleModel.php

// We need our core Database class to make the connection
require_once BASE_PATH . '/app/Core/Database.php';

class ArticleModel {
    protected $db;

    public function __construct() {
        // 1. Load your database credentials from the config file
        $config = require BASE_PATH . '/config/database.php';
        
        // 2. Instantiate the Database engine
        $this->db = new Database($config);
    }

    /**
     * Find a single article by its URL slug
     */
    public function findBySlug($slug) {
        // 3. Write the SQL query using a placeholder (:slug) for security
        $sql = "SELECT * FROM posts WHERE slug = :slug LIMIT 1";
        
        // 4. Run the query using our secure method, passing the actual slug
        $statement = $this->db->query($sql, ['slug' => $slug]);
        
        // 5. Fetch and return the single row as an associative array
        return $statement->fetch();
    }
    /**
     * Insert a new article into the database
     */
    public function create($data) {
        $sql = "INSERT INTO posts (user_id, title, slug, content, author) 
                VALUES (:user_id, :title, :slug, :content, :author)";
        
        $this->db->query($sql, [
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'slug' => $data['slug'],
            'content' => $data['content'],
            'author' => $data['author']
        ]);
    }
    /**
     * Fetch all articles from the database, newest first
     */
    public function getAll() {
        $sql = "SELECT * FROM posts ORDER BY created_at DESC";
        
        // No parameters needed for this query, so we just pass an empty array
        $statement = $this->db->query($sql, []);
        
        // Use fetchAll() to get an array containing EVERY row
        return $statement->fetchAll();
    }
    /**
     * Update an existing article in the database
     */
    public function update($data) {
        // We use the slug to find the exact row, and update the title, content, and author
        $sql = "UPDATE posts 
                SET title = :title, content = :content, author = :author 
                WHERE slug = :slug";
        
        $this->db->query($sql, [
            'title' => $data['title'],
            'content' => $data['content'],
            'author' => $data['author'],
            'slug' => $data['slug'] // Used strictly for the WHERE clause
        ]);
    }
    /**
     * Delete an article from the database
     */
    public function delete($slug) {
        $sql = "DELETE FROM posts WHERE slug = :slug";
        
        // Execute the query securely
        $this->db->query($sql, ['slug' => $slug]);
    }
}