<?php
// app/views/auth/login.php
require_once '../app/views/layouts/header.php';
?>

<div class="login-box">
    <h2>Login</h2>
    <form method="POST" action="/index.php?page=login">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <?php if (isset($error) && !empty($error)): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <!-- Register Button -->
    <form action="/index.php?page=register">
        <button type="submit" class="register-btn">Register</button>
    </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>