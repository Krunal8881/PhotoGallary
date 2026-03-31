<div class="d-flex">

    <!-- 🔷 SIDEBAR -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">

        <!-- 🔷 Logo -->
        <div class="text-center mb-4">
            <img src="/PhotoGallary/images/logos/logo.jpg" 
                 width="60" height="60" 
                 class="rounded-circle mb-2">
            <h5>Gallery</h5>
        </div>

        <!-- 🔷 Menu -->
        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="index.php">
                    🏠 Home
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="index.php?action=category">
                    📂 Categories
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link text-white" href="index.php?action=upload">
                    ⬆ Upload
                </a>
            </li>

        </ul>

        <hr>

        <!-- 🔷 User Section -->
        <?php if(isset($_SESSION['user'])): ?>

            <p>👤 <?php echo $_SESSION['user']['name']; ?></p>

            <a href="index.php?action=logout" class="btn btn-danger btn-sm w-100">
                Logout
            </a>

        <?php else: ?>

            <a href="index.php?action=login" class="btn btn-outline-light btn-sm w-100 mb-2">
                Login
            </a>

            <a href="index.php?action=register" class="btn btn-outline-light btn-sm w-100">
                Register
            </a>

        <?php endif; ?>

    </div>

    <!-- 🔷 MAIN CONTENT -->
    <div class="flex-grow-1 p-4">
        <?php echo $content; ?>
    </div>

    

</div>