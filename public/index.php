<?php
// public/index.php

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Define a constant for the root directory to make paths easier later
define('BASE_PATH', dirname(__DIR__));

// 2. Require our core Router class (we will build this next)
require BASE_PATH . '/app/Core/Router.php';

// 3. Initialize the Router
$router = new Router();

// 4. Define our basic routes (URL -> Controller Action)
// $router->get('/', 'HomeController@index');
// for temp purpose I am using / as article route
$router->get('/', 'ArticleController@index');
$router->get('/about', 'AboutController@index');
$router->get('/articles', 'ArticleController@index');
$router->get('/article/create', 'ArticleController@create');
$router->post('/article/store', 'ArticleController@store');
// 1. Show the pre-filled edit form for a specific slug
$router->get('/article/{slug}/edit', 'ArticleController@edit');
// 2. Handle the form submission to update the database
$router->post('/article/update', 'ArticleController@update');
$router->post('/article/delete', 'ArticleController@destroy');
// --- AUTHENTICATION ROUTES ---
// Registration
$router->get('/register', 'AuthController@register');
$router->post('/register/store', 'AuthController@storeUser');

// Login & Logout
$router->get('/login', 'AuthController@login');
$router->post('/login/authenticate', 'AuthController@authenticate');
$router->get('/logout', 'AuthController@logout');
$router->post('/comment/store', 'CommentController@store');
$router->post('/upvote/toggle', 'UpvoteController@toggle');


$router->get('/article/{slug}', 'ArticleController@show');

// 5. Get the current URL the user is visiting
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 6. Tell the router to figure out what to do with this URL
$router->dispatch($uri);