<?php ob_start(); ?>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #7e4749, #7ba1db);
    min-height: 100vh;
}

/* Center Container */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 90vh;
}

/* Upload Card */
.upload-box {
    width: 400px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    text-align: center;
    color: #333;
}

/* Heading */
.upload-box h2 {
    margin-bottom: 20px;
    font-weight: bold;
}

/* Inputs */
.upload-box input[type="text"],
.upload-box input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: none;
    outline: none;
}

/* File input custom */
.upload-box input[type="file"] {
    background: #fff;
    cursor: pointer;
}

/* Button */
.upload-box button {
    width: 100%;
    padding: 10px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
    color: white;
    font-weight: bold;
    transition: 0.3s;
}

/* Hover */
.upload-box button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(255, 75, 43, 0.6);
}

/* Optional drag style effect */
.upload-box:hover {
    transform: translateY(-5px);
    transition: 0.3s;
}
</style>

<div class="container">
    <div class="upload-box">

        <h2>📤 Upload Photo</h2>

        <form method="post" action="index.php?action=uploadPhoto" enctype="multipart/form-data">
            
            <input type="text" name="title" placeholder="📝 Enter Title" required>

            <input type="file" name="image" required>

            <button type="submit">Upload</button>
        </form>

    </div>
</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>