<!DOCTYPE html>
<html>
<head>
    <title>Photo Gallery</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/nevbar.css">
    <!-- <link rel="stylesheet" href="css/category.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/register.css">
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?> 

<main>
    <?php echo $content; ?>
    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-success text-center m-2">
            <?php 
                echo $_SESSION['msg']; 
                unset($_SESSION['msg']); // remove after showing
            ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>