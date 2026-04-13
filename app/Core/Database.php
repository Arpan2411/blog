<?php
// app/Core/Database.php

class Database {
    public $connection;

    public function __construct($config) {
        // Construct the Data Source Name (DSN) string required by PDO
        $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset={$config['charset']}";

        // Set up secure PDO options
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Return rows as associative arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Crucial for security: force real prepared statements
        ];

        try {
            // Create the PDO instance
            $this->connection = new PDO($dsn, $config['username'], $config['password'], $options);
        } catch (PDOException $e) {
            // If the connection fails, stop the app safely without leaking credentials
            die("Database Connection Failed: " . $e->getMessage());
        }
    }

    // A helper method to run queries securely using prepared statements
    public function query($sql, $params = []) {
        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return $statement;
    }
}