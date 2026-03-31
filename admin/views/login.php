<?php ob_start(); ?>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #141e30, #243b55);
    height: 100vh;
}

/* Center container */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

/* Login Box */
.login-box {
    width: 380px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.5);
    color: white;
    text-align: center;
}

/* Heading */
.login-box h2 {
    margin-bottom: 20px;
    font-weight: bold;
}

/* Inputs */
.login-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 10px;
    border: none;
    outline: none;
}

/* Button */
.login-box button {
    width: 100%;
    padding: 10px;
    border-radius: 25px;
    border: none;
    background: linear-gradient(45deg, #ff512f, #dd2476);
    color: white;
    font-weight: bold;
    transition: 0.3s;
}

/* Hover */
.login-box button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(221, 36, 118, 0.6);
}

/* Icon effect */
.login-box h2::after {
    content: " 🔐";
}
</style>

<div class="container">

    <div class="login-box">
        <h2>Admin Login</h2>

        <form method="post" action="index.php?action=loginCheck">
            <input type="text" name="username" placeholder="👤 Username" required>
            <input type="password" name="password" placeholder="🔑 Password" required>

            <button type="submit">Login</button>
        </form>
    </div>

</div>

<?php
// $content = ob_get_clean();
// include "views/main.php";
?>