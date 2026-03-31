<?php ob_start(); ?>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
}

/* Center container */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 90vh;
}

/* Card */
.edit-box {
    width: 420px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    color: white;
    text-align: center;
}

/* Heading */
.edit-box h2 {
    margin-bottom: 20px;
}

/* Inputs */
.edit-box input[type="text"],
.edit-box input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: none;
    outline: none;
}

/* Image Preview */
.preview-img {
    border-radius: 10px;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.preview-img:hover {
    transform: scale(1.05);
}

/* Button */
.edit-box button {
    width: 100%;
    padding: 10px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    font-weight: bold;
    transition: 0.3s;
}

.edit-box button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(0, 114, 255, 0.6);
}
</style>

<div class="container">

    <div class="edit-box">

        <h2>✏ Edit Photo</h2>

        <form method="post" action="index.php?action=updatePhoto" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?php echo $photo['id']; ?>">

            <input type="text" name="title" 
                   value="<?php echo $photo['title']; ?>" 
                   placeholder="Enter title">

            <img src="/PhotoGallary/<?php echo $photo['image']; ?>" 
                 width="150" 
                 class="mb-3 preview-img">

            <input type="file" name="image">

            <button type="submit">Update Photo</button>
        </form>

    </div>

</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>