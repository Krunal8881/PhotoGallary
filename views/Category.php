<?php ob_start(); ?>

<style>
    body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1d2b64, #f8cdda);
    min-height: 100vh;
}

/* Title */
h2 {
    color: #fff;
    font-weight: bold;
    letter-spacing: 1px;
}

/* Card Style */
.category-card {
    border-radius: 15px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    color: #fff;
    transition: 0.4s;
    position: relative;
    overflow: hidden;
}

/* Hover Animation */
.category-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 15px 35px rgba(0,0,0,0.5);
}

/* Glow effect */
.category-card::before {
    content: "";
    position: absolute;
    width: 150%;
    height: 150%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
    top: -50%;
    left: -50%;
    transform: rotate(25deg);
    opacity: 0;
    transition: 0.5s;
}

.category-card:hover::before {
    opacity: 1;
    animation: shine 1s linear;
}

@keyframes shine {
    from { transform: translateX(-100%) rotate(25deg); }
    to { transform: translateX(100%) rotate(25deg); }
}

/* Category Name */
.category-card h5 {
    font-size: 18px;
    margin-bottom: 15px;
}

/* Button */
.category-card .btn {
    border-radius: 20px;
    padding: 6px 15px;
    background: linear-gradient(45deg, #ff9800, #ff3cac);
    border: none;
    color: white;
    transition: 0.3s;
}

.category-card .btn:hover {
    transform: scale(1.1);
    background: linear-gradient(45deg, #ff3cac, #ff9800);
}

/* Grid spacing fix */
.row {
    gap: 10px 0;
}
</style>

 <h2 class="text-center mb-4">📂 Categories</h2>

<div class="container mt-4">

   

    <div class="row">

        <?php foreach($categories as $cat): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="category-card text-center">

                    <h5><?php echo $cat['name']; ?></h5>

                   <a href="index.php?action=category&id=<?php echo $cat['category_id']; ?>" 
                    class="btn btn-dark btn-sm mt-2">
                        View Photos
                    </a>

                </div>
            </div>
        <?php endforeach; ?>

    </div>

</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>