<?php
session_start();
require_once "models/Admin.php";
require_once "models/Category.php";

class AdminController {

    public function login() {
        require "views/login.php";
    }

    public function loginCheck() {
        $adminModel = new Admin();

        $admin = $adminModel->login($_POST['username'], $_POST['password']);

        if ($admin) {
            // $id = 1;
            $_SESSION['admin'] = $admin;
            $_SESSION['id'] = $id;
            header("Location: index.php?action=dashboard");
        } else {
            echo "Invalid Login!";
        }
    }

    public function dashboard() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=adminLogin");
            exit();
        }

        require "views/dashboard.php";
    }

    public function addCategory() {
        require "views/add_category.php";
    }

    public function saveCategory() {
        global $conn;

        $name = $_POST['name'];

        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();

        header("Location: index.php?action=dashboard");
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }

    public function photos() {
        global $conn;

        $result = $conn->query("SELECT * FROM photos");
        $photos = $result->fetch_all(MYSQLI_ASSOC);

        require "views/photos.php";
    }

    public function uploadPhoto() {
        global $conn;

        $title = $_POST['title'];

        $imageName = time() . "_" . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        $path = __DIR__ . "/../../images/" . $imageName;

        move_uploaded_file($tmp, $path);

        $dbPath = "images/" . $imageName;

        $stmt = $conn->prepare("INSERT INTO photos (title, image) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $dbPath);
        $stmt->execute();

        header("Location: index.php?action=photos");
    }

    public function deletePhoto() {
        global $conn;

        $id = $_GET['id'];

        // 🔹 Get image path
        $res = $conn->query("SELECT image FROM photos WHERE id=$id");
        $photo = $res->fetch_assoc();

        // 🔹 Delete file
        unlink(__DIR__ . "/../../" . $photo['image']);

        // 🔹 Delete DB record
        $conn->query("DELETE FROM photos WHERE id=$id");

        header("Location: index.php?action=photos");
    }

    public function editPhoto() {
        global $conn;

        $id = $_GET['id'];

        $res = $conn->query("SELECT * FROM photos WHERE id=$id");
        $photo = $res->fetch_assoc();

        require "views/edit_photo.php";
    }

    public function updatePhoto() {
        global $conn;

        $id = $_POST['id'];
        $title = $_POST['title'];

        if (!empty($_FILES['image']['name'])) {

            $imageName = time() . "_" . $_FILES['image']['name'];
            $tmp = $_FILES['image']['tmp_name'];

            $path = __DIR__ . "/../../images/" . $imageName;
            move_uploaded_file($tmp, $path);

            $dbPath = "images/" . $imageName;

            $stmt = $conn->prepare("UPDATE photos SET title=?, image=? WHERE id=?");
            $stmt->bind_param("ssi", $title, $dbPath, $id);

        } else {
            $stmt = $conn->prepare("UPDATE photos SET title=? WHERE id=?");
            $stmt->bind_param("si", $title, $id);
        }

        $stmt->execute();

        header("Location: index.php?action=photos");
    }

  public function profile() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=adminLogin");
            exit();
        }

        global $conn;

        // 🔹 Safe check
        if (!isset($_SESSION['admin']['id'])) {
            die("Admin ID not found in session");
        }

        $id = $_SESSION['admin']['id'];

        // 🔹 Prepared query (SAFE)
        $stmt = $conn->prepare("SELECT * FROM profile WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $profile = $stmt->get_result()->fetch_assoc();

        // 🔹 If no profile exists
        if (!$profile) {
            $profile = [
                'name' => '',
                'company' => '',
                'details' => '',
                'mobile' => '',
                'instagram' => '',
                'image' => 'images/logo.png'
            ];
        }

        require "views/profile.php";
    }

    public function updateProfile() {
        global $conn;

        $id = $_POST['id'];
        $name = $_POST['name'];
        $company = $_POST['company'];
        $details = $_POST['details'];
        $mobile = $_POST['mobile'];
        $instagram = $_POST['instagram'];

        // 🔹 Image upload
        if (!empty($_FILES['image']['name'])) {

            $imageName = time() . "_" . $_FILES['image']['name'];
            $tmp = $_FILES['image']['tmp_name'];

            $path = __DIR__ . "/../../images/" . $imageName;
            move_uploaded_file($tmp, $path);

            $dbPath = "images/" . $imageName;

            $stmt = $conn->prepare("UPDATE profile SET name=?, company=?, details=?, mobile=?, instagram=?, image=? WHERE id=?");
            $stmt->bind_param("ssssssi", $name, $company, $details, $mobile, $instagram, $dbPath, $id);

        } else {
            $stmt = $conn->prepare("UPDATE profile SET name=?, company=?, details=?, mobile=?, instagram=? WHERE id=?");
            $stmt->bind_param("sssssi", $name, $company, $details, $mobile, $instagram, $id);
        }

        $stmt->execute();

        header("Location: index.php?action=profile");
    }

    public function about() {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?action=adminLogin");
            exit();
        }

        global $conn;

        // 🔹 Safe check
        if (!isset($_SESSION['admin']['id'])) {
            die("Admin ID not found in session");
        }

        $id = $_SESSION['admin']['id'];

        // 🔹 Prepared query (SAFE)
        $stmt = $conn->prepare("SELECT * FROM profile WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $profile = $stmt->get_result()->fetch_assoc();

        // 🔹 If no profile exists
        if (!$profile) {
            $profile = [
                'name' => '',
                'company' => '',
                'details' => '',
                'mobile' => '',
                'instagram' => '',
                'image' => 'images/logo.png'
            ];
        }

        require "views/about.php";
    }
}