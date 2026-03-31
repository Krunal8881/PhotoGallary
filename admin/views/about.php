<?php ob_start(); ?>

<div class="container">

    <h2 class="mb-4">👤 Profile</h2>

    <div class="card p-4">

        <!-- 🔹 Profile Image -->
        <div class="text-center mb-3">
            <img src="/PhotoGallary/<?php echo $profile['image'] ?? 'images/logos/logo.png'; ?>" 
                 width="120" height="120" 
                 class="rounded-circle border">
        </div>

        <!-- 🔹 Profile Details -->
        <div class="mb-3">
            <strong>Name:</strong> <?php echo $profile['name']; ?>
        </div>

        <div class="mb-3">
            <strong>Company:</strong> <?php echo $profile['company']; ?>
        </div>

        <div class="mb-3">
            <strong>Details:</strong> <?php echo $profile['details']; ?>
        </div>

        <div class="mb-3">
            <strong>Mobile:</strong> <?php echo $profile['mobile']; ?>
        </div>

        <div class="mb-3">
            <strong>Instagram:</strong> 
            <a href="<?php echo $profile['instagram']; ?>" target="_blank">
                <?php echo $profile['instagram']; ?>
            </a>
        </div>

        <!-- 🔹 Edit Button -->
        <a href="index.php?action=updateProfile" class="btn btn-primary">
            Edit Profile
        </a>

    </div>

</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>