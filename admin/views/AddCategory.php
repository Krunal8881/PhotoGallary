<?php ob_start(); ?>

<div class="container mt-4">
    <h2>Add Category</h2>

    <form method="post" action="index.php?action=saveCategory">
        <input type="text" name="name" class="form-control mb-2" placeholder="Category Name">
        <button class="btn btn-dark">Save</button>
    </form>
</div>

<?php
$content = ob_get_clean();
include "views/layouts/main.php";
?>