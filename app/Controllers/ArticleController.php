<?php
// app/Controllers/ArticleController.php

// We must require the Base Controller so we can inherit its view() method
require_once BASE_PATH . '/app/Core/Controller.php';
require_once BASE_PATH . '/app/Models/ArticleModel.php';
require_once BASE_PATH . '/app/Models/UpvoteModel.php';

class ArticleController extends Controller {

    // Fetch and display all articles
    public function index() {
        $articleModel = new ArticleModel();
        
        // Fetch all rows from the database
        $articles = $articleModel->getAll();

        // Pass the array of articles to the view
        $this->view('articles/index', ['articles' => $articles]);
    }
    
    // The $params array comes directly from our Router
    public function show($params) {
        
        // Extract the {slug} from the URL
        $slug = $params['slug'];

        $articleModel = new ArticleModel();

        $article = $articleModel->findBySlug($slug);

        // LATER: We will ask the ArticleModel to fetch this from the database using SQL.
        // FOR NOW: We simulate database data.
        if (!$article) {
            // Send a 404 Not Found response and stop executing
            http_response_code(404);
            die("<h1>404 - Article Not Found</h1>");
        }

        require_once BASE_PATH . '/app/Models/CommentModel.php'; 
        
        $commentModel = new CommentModel();
        $comments = $commentModel->getByPostId($article['id']);

        $upvoteModel = new UpvoteModel();
        $upvoteCount = $upvoteModel->getCount($article['id']);
        
        $hasUpvoted = false;
        if (isset($_SESSION['user_id'])) {
            $hasUpvoted = $upvoteModel->hasUpvoted($_SESSION['user_id'], $article['id']);
        }

        // Pass BOTH the article data AND the comments array to the view
        $data = [
            'article' => $article,
            'comments' => $comments,
            'upvoteCount' => $upvoteCount,
            'hasUpvoted' => $hasUpvoted
        ];

        // Pass the data array to the view
        // This looks for a file at app/Views/articles/show.php
        $this->view('articles/show', $data);
    }

    public function create() {
        // if not logged in, redirect to login page
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }
        $this->view('articles/create');
    }

    public function store() {
        // Ensure this is actually a POST request
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // SECURITY: Double-check they are logged in
            if (!isset($_SESSION['user_id'])) { die("Unauthorized: You must be logged in to create an article."); }
            
            // Grab the form inputs
            $title = $_POST['title'];
            $content = $_POST['content'];
            // $author = $_POST['author'];

            // Generate a URL-friendly slug from the title
            // e.g., "My Awesome Post!" becomes "my-awesome-post"
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

            // Prepare the data array for the Model
            $articleData = [
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'author' => $_SESSION['user_name'], // Use the logged-in user's name as the author
                'user_id' => $_SESSION['user_id'] // Store the user ID for ownership
            ];

            // Instantiate the Model and save to the database
            $articleModel = new ArticleModel();
            $articleModel->create($articleData);

            // Redirect the user to their newly created article
            header("Location: /article/" . $slug);
            exit; // Always exit after a header redirect
        }
    }
    // app/Controllers/ArticleController.php

    // 1. Show the Edit Form
    public function edit($params) {
        $slug = $params['slug'];
        $articleModel = new ArticleModel();
        
        // Fetch the existing article
        $article = $articleModel->findBySlug($slug);

        if (!$article) {
            http_response_code(404);
            die("<h1>404 - Article Not Found</h1>");
        }
        // If not logged in, OR the logged-in ID doesn't match the post's author ID
        if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $article['user_id']) {
            die("<h1>403 - Forbidden</h1><p>You do not have permission to edit this post.</p>");
        }

        // Pass the existing data to a new 'edit' view
        $this->view('articles/edit', $article);
    }

    // 2. Process the Update
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Gather the submitted form data
            $articleData = [
                'title' => $_POST['title'],
                'content' => $_POST['content'],
                'author' => $_POST['author'],
                'slug' => $_POST['slug'] // We will pass this secretly in the form
            ];

            // Update the database
            $articleModel = new ArticleModel();
            $articleModel->update($articleData);

            // Redirect back to the updated article page
            header("Location: /article/" . $_POST['slug']);
            exit;
        }
    }
    // Delete an article
    public function destroy() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Grab the slug from the hidden form input
            $slug = $_POST['slug'];

            // Ask the model to delete it
            $articleModel = new ArticleModel();
            $articleModel->delete($slug);

            // Redirect back to the list of all articles
            header("Location: /articles");
            exit;
        }
    }
}