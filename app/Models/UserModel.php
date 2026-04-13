<?php
// app/Models/UserModel.php

require_once BASE_PATH . '/app/Core/Database.php';

class UserModel {
    protected $db;

    public function __construct() {
        $config = require BASE_PATH . '/config/database.php';
        $this->db = new Database($config);
    }

    // 1. Find a user by their email (Used for Logging In)
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $statement = $this->db->query($sql, ['email' => $email]);
        return $statement->fetch();
    }

    // 2. Create a new user (Used for Registration)
    public function create($data) {
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        
        // SECURITY MVP: We NEVER save raw passwords. We hash them using PHP's built-in bcrypt engine.
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        $this->db->query($sql, [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $hashedPassword // Save the secure hash, not the real password
        ]);
    }
}