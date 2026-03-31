<?php ob_start(); ?>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #eef2f3, #dfe9f3);
}

/* Title */
h2 {
    font-weight: bold;
    color: #333;
}

/* Upload Box */
.upload-box {
    background: rgba(255,255,255,0.6);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.upload-box:hover {
    transform: translateY(-5px);
}

/* Inputs */
.upload-box input {
    border-radius: 10px;
}

/* Upload Button */
.upload-box button {
    border-radius: 20px;
    transition: 0.3s;
}

.upload-box button:hover {
    transform: scale(1.05);
}

/* TABLE */
.table {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

/* Table Header */
.table th {
    background: linear-gradient(45deg, #6a11cb, #2575fc);
    color: white;
    text-align: center;
}

/* Table Rows */
.table td {
    text-align: center;
    vertical-align: middle;
}

/* Hover Effect */
.table tbody tr:hover {
    background: #f1f5ff;
    transform: scale(1.01);
    transition: 0.2s;
}

/* Image */
.table img {
    border-radius: 10px;
    transition: 0.3s;
}

.table img:hover {
    transform: scale(1.2);
}

/* Buttons */
.btn {
    border-radius: 20px;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
}

/* Edit Button Glow */
.btn-primary:hover {
    box-shadow: 0 0 10px rgba(0,123,255,0.6);
}

/* Delete Button Glow */
.btn-danger:hover {
    box-shadow: 0 0 10px rgba(255,0,0,0.6);
}
</style>

<div class="container-fluid">

    <h2 class="mb-4">📸 Manage Photos</h2>

    <!-- 🔹 Upload Form -->
    <div class="upload-box mb-4">
        <form method="post" action="index.php?action=uploadPhoto" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="📝 Enter Title" class="form-control mb-2" required>
            <input type="file" name="image" class="form-control mb-2" required>
            <button class="btn btn-success w-100">Upload</button>
        </form>
    </div>

    <!-- 🔹 Photos Table -->
    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Title</th>
            <th>Action</th>
        </tr>

        <?php foreach($photos as $p): ?>
        <tr>
            <td><?php echo $p['id']; ?></td>

            <td>
                <img src="/PhotoGallary/<?php echo $p['image']; ?>" width="80">
            </td>

            <td><?php echo $p['title']; ?></td>

            <td>
                <a href="index.php?action=editPhoto&id=<?php echo $p['id']; ?>" 
                   class="btn btn-primary btn-sm">Edit</a>

                <a href="index.php?action=deletePhoto&id=<?php echo $p['id']; ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this photo?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>