<?php ob_start(); ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="card shadow-lg p-4" style="width: 450px; border-radius: 15px;">

        <h2 class="text-center mb-3">👤 Profile</h2>

        <!-- ✅ Success Alert -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success text-center">
                <?php echo $_SESSION['success']; ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <!-- 🔹 Profile Image -->
        <div class="text-center mb-3">
            <img src="/PhotoGallary/<?php echo $profile['image'] ?? 'images/logos/logo.png'; ?>" 
                 width="120" height="120" 
                 class="rounded-circle border border-3 shadow">
        </div>

        <form method="post" action="index.php?action=updateProfile" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo $profile['id']; ?>">

            <div class="mb-2">
                <input type="text" name="name" 
                       value="<?php echo $profile['name']; ?>" 
                       class="form-control" placeholder="👤 Full Name">
            </div>

            <div class="mb-2">
                <input type="text" name="company" 
                       value="<?php echo $profile['company']; ?>" 
                       class="form-control" placeholder="🏢 Company Name">
            </div>

            <div class="mb-2">
                <textarea name="details" class="form-control" placeholder="📝 Details"><?php echo $profile['details']; ?></textarea>
            </div>

            <div class="mb-2">
                <input type="text" name="mobile" 
                       value="<?php echo $profile['mobile']; ?>" 
                       class="form-control" placeholder="📱 Mobile Number">
            </div>

            <div class="mb-2">
                <input type="text" name="instagram" 
                       value="<?php echo $profile['instagram']; ?>" 
                       class="form-control" placeholder="📸 Instagram Link">
            </div>

            <div class="mb-3">
                <label class="form-label">Profile Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Update Profile
            </button>

        </form>

    </div>

</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>