<?php ob_start(); ?>

<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    height: 100vh;
}

/* Center Container */
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

/* Glass Card */
.login-box {
    width: 350px;
    padding: 30px;
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    color: white;
    text-align: center;
}

/* Heading */
.login-box h2 {
    margin-bottom: 20px;
}

/* Inputs */
.login-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: none;
    border-radius: 8px;
    outline: none;
}

/* Button */
.login-box button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #ff7eb3;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-box button:hover {
    background: #ff4e8a;
    transform: scale(1.05);
}

/* Extra link */
.login-box a {
    color: #fff;
    text-decoration: none;
    font-size: 14px;
}
</style>

<div class="container">
    <div class="login-box">
        <h2>🔐 Login</h2>

        <form method="post" action="index.php?action=loginUser">
            <input type="email" name="email" placeholder="📧 Email" required>
            <input type="password" name="password" placeholder="🔑 Password" required>

            <button type="submit">Login</button>
        </form>

        <p style="margin-top:15px;">
            Don't have an account? <a href="views/register.php">Register</a>
        </p>
    </div>
</div>

<?php
$content = ob_get_clean();
include "views/main.php";
?>