<?php
require_once "controllers/AdminController.php";

$admin = new AdminController();

// 🔹 Get action from URL
$action = $_GET['action'] ?? 'adminLogin';

// 🔹 SWITCH START
switch ($action) {

    case 'adminLogin':
        $admin->login();
        break;

    case 'loginCheck':
        $admin->loginCheck();
        break;

    case 'dashboard':
        $admin->dashboard();
        break;

    case 'addCategory':
        $admin->addCategory();
        break;

    case 'saveCategory':
        $admin->saveCategory();
        break;

    case 'adminLogout':
        $admin->logout();
        break;

    case 'profile':
    $admin->profile();
    break;

    case 'updateProfile':
    $admin->updateProfile();
    break;

    case 'photos':
    $admin->photos();
    break;

    case 'uploadPhoto':
        $admin->uploadPhoto();
        break;

    case 'deletePhoto':
        $admin->deletePhoto();
        break;

    case 'editPhoto':
        $admin->editPhoto();
        break;

    case 'updatePhoto':
        $admin->updatePhoto();
        break;

    case 'videos':
        echo "Manage Videos";
        break;

    case 'chart':
        echo "Growth Chart Page";
        break;

    case 'views':
        echo "Site View Count Page";
        break;  
    case 'about':
        $admin->about();
        break;      

    default:
        $admin->adminLogin();
}