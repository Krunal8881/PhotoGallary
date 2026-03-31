<?php

class Photo {

    // Get all Photos
    public function getAllPhotos() {
        global $conn;

        $result = $conn->query("SELECT * FROM photos");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPhotosByCategory($category_id) {
        global $conn;

        // 🔹 If no category selected → return all photos
        if (!$category_id) {
            $result = $conn->query("SELECT * FROM photos");
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        // 🔹 Fetch photos by category
        $stmt = $conn->prepare("SELECT * FROM photos WHERE category_id = ?");
        
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("i", $category_id);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}