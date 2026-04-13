<?php
// app/Controllers/AuthController.php

require_once BASE_PATH . '/app/Core/Controller.php';
require_once BASE_PATH . '/app/Models/UserModel.php';

class AuthController extends Controller {

    // --- REGISTRATION ---
    
    // 1. Show the registration form
    public function register() {
        $this->view('auth/register');
    }

    // 2. Process the registration
    public function storeUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new UserModel();
            
            // Check if email already exists (Basic Validation)
            $existingUser = $userModel->findByEmail($_POST['email']);
            if ($existingUser) {
                die("Email already registered. Go back and try logging in.");
            }

            // Create the user
            $userModel->create([
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password' => $_POST['password']
            ]);

            // Redirect to login page after successful registration
            header("Location: /login");
            exit;
        }
    }

    // --- LOGIN & LOGOUT ---

    // 3. Show the login form
    public function login() {
        $this->view('auth/login');
    }

    // 4. Process the login
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new UserModel();
            $user = $userModel->findByEmail($email);

            // Verify if user exists AND the password matches the hash
            if ($user && password_verify($password, $user['password'])) {
                
                // SUCCESS! Store user details in the Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Redirect to the homepage feed
                header("Location: /articles");
                exit;
            } else {
                // FAILED LOGIN
                die("Invalid email or password. Go back and try again.");
            }
        }
    }

    // 5. Process Logout
    public function logout() {
        // Destroy the session variables and the session itself
        session_unset();
        session_destroy();

        // Redirect back to the homepage
        header("Location: /articles");
        exit;
    }
}