<?php ob_start(); ?>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #eef2f3, #dfe9f3);
}

/* Title */
h2 {
    font-weight: bold;
    color: #333;
}

/* Dashboard Cards */
.dashboard-card {
    border-radius: 20px;
    padding: 25px;
    color: white;
    text-align: center;
    transition: 0.4s;
    position: relative;
    overflow: hidden;
}

/* Gradient Variants */
.card1 { background: linear-gradient(135deg, #ff7e5f, #feb47b); }
.card2 { background: linear-gradient(135deg, #6a11cb, #2575fc); }
.card3 { background: linear-gradient(135deg, #11998e, #38ef7d); }
.card4 { background: linear-gradient(135deg, #fc466b, #3f5efb); }

/* Hover Effect */
.dashboard-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

/* Glow animation */
.dashboard-card::before {
    content: "";
    position: absolute;
    width: 150%;
    height: 150%;
    background: rgba(255,255,255,0.2);
    top: -50%;
    left: -50%;
    transform: rotate(25deg);
    opacity: 0;
    transition: 0.5s;
}

.dashboard-card:hover::before {
    opacity: 1;
    animation: shine 1s linear;
}

@keyframes shine {
    from { transform: translateX(-100%) rotate(25deg); }
    to { transform: translateX(100%) rotate(25deg); }
}

/* Text */
.dashboard-card h5 {
    font-size: 18px;
    margin-bottom: 10px;
}

.dashboard-card h3 {
    font-size: 28px;
    font-weight: bold;
}
</style>

<div class="container-fluid">

    <h2 class="mb-4">Dashboard</h2>

    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="dashboard-card card1">
                <h5>📸 Total Photos</h5>
                <h3>120</h3>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="dashboard-card card2">
                <h5>🎥 Total Videos</h5>
                <h3>45</h3>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="dashboard-card card3">
                <h5>👀 Visitors</h5>
                <h3>2,340</h3>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="dashboard-card card4">
                <h5>📂 Categories</h5>
                <h3>8</h3>
            </div>
        </div>

    </div>

</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>