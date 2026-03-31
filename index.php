<?php
require_once "controllers/HomeController.php";
require_once "controllers/AuthController.php";

$action = $_GET['action'] ?? 'home';

$auth = new AuthController();

switch ($action) {
    case 'login':
        $auth->login();
        break;
    case 'register':
        $auth->register();
        break;
    case 'loginUser':
        $auth->loginUser();
        break;
    case 'registerUser':
        $auth->registerUser();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'category':
        $home = new HomeController();
        $home->category();
        break;    
    case 'uploadPhoto':
        $home = new HomeController();
        $home->uploadPhoto();
        break;      
    default:
        $home = new HomeController();
        $home->index();
}