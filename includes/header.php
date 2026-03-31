<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

    <!-- 🔷 Logo with Image -->
    <div class="navbar-brand d-flex align-items-center">
        <img src="images/logos/logo.png" 
            alt="Gallery Logo" 
            width="50" 
            height="50" 
            class="me-2 rounded-circle"
            style="object-fit: cover;">
        
        <span class="fw-bold">Gallery</span>
    </div>
    <!-- 🔷 Toggle Button (Mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- 🔷 Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php"><b>Home</b></a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="index.php?action=category">
                <b>Categories</b>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="index.php?action=uploadPhoto">
                <b>Upload</b>
            </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#"><b>Contact</b></a>
        </li>
      </ul>

      <!-- 🔷 Profile Section -->
      

       <?php
// ALWAYS at top of main.php
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
      ?>

      <ul class="navbar-nav d-flex align-items-center">

      <b><?php if(isset($_SESSION['user'])): ?></b>

          <!-- 👤 Username -->
          <li class="nav-item me-3">
              <span class="nav-link text-white">
                  👤 <?php echo $_SESSION['user']['name']; ?>
              </span>
          </li>

          <!-- 🔴 Logout Button -->
          <li class="nav-item">
              <a class="btn btn-danger btn-sm" href="index.php?action=logout">
                  Logout
              </a>
          </li>

      <?php else: ?>

          <!-- 🔐 Login -->
          <li class="nav-item">
              <a class="nav-link" href="index.php?action=login">Login</a>
          </li>

          <!-- 📝 Register -->
          <li class="nav-item">
              <a class="nav-link" href="index.php?action=register">Register</a>
          </li>

      <?php endif; ?>

      </ul>

    </div>
  </div>
</nav>