<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Photo Gallery</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
     <style>

                /* BODY */
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #eef2f7;
        }

        /* SIDEBAR */
        .bg-dark {
            background: linear-gradient(180deg, #0f2027, #203a43, #2c5364) !important;
            box-shadow: 5px 0 25px rgba(0,0,0,0.5);
            position: sticky;
            top: 0;
        }

        /* LOGO */
        .bg-dark img {
            border: 3px solid rgba(255,255,255,0.7);
            padding: 2px;
            transition: 0.3s;
        }
        .bg-dark img:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px #fff;
        }

        /* TITLE */
        .bg-dark h5 {
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* NAV LINKS */
        .nav-link {
            color: #ccc !important;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        /* HOVER EFFECT */
        .nav-link:hover {
            background: linear-gradient(45deg, #ff9800, #ff3cac);
            color: #fff !important;
            transform: translateX(10px);
            box-shadow: 0 0 12px rgba(255, 60, 172, 0.6);
        }

        /* ACTIVE LINK */
        .nav-link.active {
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: #fff !important;
        }

        /* USER NAME */
        .bg-dark p {
            text-align: center;
            font-weight: 500;
        }

        /* BUTTON */
        .btn {
            border-radius: 25px;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        /* MAIN CONTENT */
        .bg-light {
            background: linear-gradient(135deg, #f5f7fa, #e4ecf7) !important;
        }

        /* CARD (for dashboard pages) */
        .card {
            border-radius: 15px;
            border: none;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #ff9800;
            border-radius: 10px;
        }

     </style>
    
</head>
<body>

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="d-flex">

    <!-- 🔷 SIDEBAR -->
    <div class="bg-dark text-white p-3" style="width:250px; min-height:100vh;">

        <!-- 🔷 Logo -->
        <div class="text-center mb-4">
            
            <img src="images/logos/logo.png" width="80" class="rounded-circle mb-2">
            <h5>Admin Panel</h5>
        </div>

        <!-- 🔷 MENU -->
        <ul class="nav flex-column">

            <li class="nav-item mb-2">
               <a class="nav-link <?php if($_GET['action']=='dashboard') echo 'active'; ?>" href="index.php?action=dashboard">
                    🏠 Home
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if($_GET['action']=='profile') echo 'active'; ?>" href="index.php?action=profile">
                    👤 Profile
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if($_GET['action']=='photos') echo 'active'; ?>" href="index.php?action=photos">
                    🖼 Photos
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if($_GET['action']=='videos') echo 'active'; ?>" href="index.php?action=videos">
                    🎥 Videos
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if($_GET['action']=='chart') echo 'active'; ?>" href="index.php?action=chart">
                    📊 Growth Chart
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if($_GET['action']=='views') echo 'active'; ?>" href="index.php?action=views">
                    👁 Site Views
                </a>
            </li>

            <li class="nav-item mb-2">
                <a class="nav-link <?php if($_GET['action']=='About') echo 'active'; ?>" href="index.php?action=about">
                    About
                </a>
            </li>

        </ul>

        <hr>

        <!-- 🔷 AUTH SECTION -->
        <?php if(isset($_SESSION['admin'])): ?>

            <p>👨‍💼 <?php echo $_SESSION['admin']['username']; ?></p>

            <a href="index.php?action=adminLogout" class="btn btn-danger w-100">
                Logout
            </a>

        <?php else: ?>

            <a href="index.php?action=adminLogin" class="btn btn-outline-light w-100 mb-2">
                Login
            </a>

        <?php endif; ?>

    </div>

    <!-- 🔷 MAIN CONTENT -->
    <div class="flex-grow-1 p-4 bg-light">
        <?php echo $content; ?>
    </div>

</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>