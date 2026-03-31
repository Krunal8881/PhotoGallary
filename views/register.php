<?php ob_start(); ?>

<div class="container">
    <div class="register-box">
        <h2>📝 Register</h2>

        <form method="post" action="index.php?action=registerUser">
            <input type="text" name="name" placeholder="👤 Name" required>
            <input type="email" name="email" placeholder="📧 Email" required>
            <input type="password" name="password" placeholder="🔑 Password" required>

            <button type="submit">Register</button>
        </form>

        <p style="margin-top:15px;">
            Already have an account? 
            <a href="index.php?action=login">Login</a>
        </p>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . "/main.php";   // ✅ FIX
?>