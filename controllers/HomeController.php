<?php
require_once "models/Photo.php";

class HomeController {

    public function index() {
        $photoModel = new Photo();
        $photos = $photoModel->getAllPhotos();

        require "views/index.php";
    }

   public function category() {

    require_once "models/Category.php";
    require_once "models/Photo.php";

    $categoryModel = new Category();
    $photoModel = new Photo();

    $categories = $categoryModel->getAll();

    // 🔹 If category clicked → show photos
    if (isset($_GET['id'])) {

        $category_id = $_GET['id'];

        $category = $categoryModel->getById($category_id);
        $photos = $photoModel->getPhotosByCategory($category_id);

        require "views/category_photos.php"; // show photos

    } else {
        // 🔹 Show all categories
        require "views/Category.php";
    }
}

    // public function upload() {
       
    // }

    public function uploadPhoto() {
        global $conn;

        //  session_start();

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }

        require "views/upload.php";

        // 🔹 Check if file selected
        if (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
            die("Image upload failed!");
        }

        $title = $_POST['title'];

        $imageName = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        // 🔹 Avoid duplicate names
        $imageName = time() . "_" . $imageName;

        $path = "images/" . $imageName;

        // 🔹 Move file
        if (!move_uploaded_file($tmp, $path)) {
            die("Failed to upload image!");
        }

        // 🔹 Insert into DB
        $stmt = $conn->prepare("INSERT INTO photos (title, image) VALUES (?, ?)");
        
        if (!$stmt) {
            die("DB Error: " . $conn->error);
        }

        $stmt->bind_param("ss", $title, $path);
        
        if (!$stmt->execute()) {
            die("Insert failed: " . $stmt->error);
        }

       // ✅ Success message
        $_SESSION['msg'] = "✅ Photo uploaded successfully!";

        header("Location: index.php");
        
    }
}
