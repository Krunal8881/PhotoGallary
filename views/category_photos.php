<?php ob_start(); ?>

<style>
/* Back Button */
.back-btn {
    display: inline-block;
    margin-bottom: 15px;
    padding: 8px 15px;
    border-radius: 20px;
    background: linear-gradient(45deg, #ff9800, #ff3cac);
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

.back-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 10px rgba(255, 60, 172, 0.6);
}

/* Card Hover Effect */
.card {
    border-radius: 15px;
    overflow: hidden;
    transition: 0.4s;
}

.card:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

/* Image zoom on hover */
.card img {
    transition: 0.4s;
}

.card:hover img {
    transform: scale(1.1);
}
</style>

 <h2 class="mb-4 text-center">
        📂 <?php echo $category['name']; ?>
</h2>
<div class="container mt-4">

    <div class="row">

        <?php if(!empty($photos)): ?>
            <?php foreach($photos as $photo): ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm">

                        <img src="<?php echo $photo['image']; ?>" 
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">

                        <div class="card-body text-center">
                            <h6><?php echo $photo['title']; ?></h6>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">No photos in this category</p>
        <?php endif; ?>

    </div>

    

</div>

<!-- 🔙 Back Button -->
    <a href="index.php" class="back-btn">⬅ Back</a>
    
<?php
$content = ob_get_clean();
include "views/main.php";
?>