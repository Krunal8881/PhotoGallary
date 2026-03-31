<?php
require_once "config/database.php";

class Category {

    // 🔹 Get all categories
    public function getAll() {
        global $conn;

        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 🔹 Get category by ID
    public function getById($id) {
        global $conn;

        $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // 🔹 Add new category
    public function insert($name) {
        global $conn;

        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        
        if (!$stmt) {
            die("Error: " . $conn->error);
        }

        $stmt->bind_param("s", $name);
        return $stmt->execute();
    }

    // 🔹 Delete category (optional)
    public function delete($id) {
        global $conn;

        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}