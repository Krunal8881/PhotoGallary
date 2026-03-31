<?php ob_start(); ?>

<div class="gallery">
    <?php foreach ($photos as $photo): ?>
        <div class="col-md-3 mb-4">
            <div class="card">

                <img src="<?php echo $photo['image']; ?>" 
                    class="card-img-top"
                    style="height:200px; object-fit:cover;">

                <div class="card-body text-center">
                    <h6><?php echo $photo['title']; ?></h6>
                </div>

            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>