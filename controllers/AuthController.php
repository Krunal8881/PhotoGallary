<?php
session_start();
require_once "models/User.php";

class AuthController {

    public function login() {
        require "views/login.php";
    }

    public function register() {
        require "views/register.php";
    }

    public function loginUser() {
        $userModel = new User();

        $user = $userModel->login($_POST['email'], $_POST['password']);

        if ($user) {
            $_SESSION['user'] = $user;
            header("Location: index.php");
        } else {
            echo "Invalid Login!";
        }
    }

    public function registerUser() {
        $userModel = new User();

        $userModel->register($_POST['name'], $_POST['email'], $_POST['password']);
        header("Location: index.php?action=login");
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}