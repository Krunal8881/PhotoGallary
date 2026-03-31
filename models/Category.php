<?php
    
class Category
{
    public function getAll()
    {
        global $conn;

        $result = $conn->query("SELECT * FROM categories");

        if (!$result) {
            die("Query failed: " . $conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id)
    {
        global $conn;

        $stmt = $conn->prepare("SELECT * FROM categories WHERE category_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result ? $result->fetch_assoc() : null;
    }
}
?>
