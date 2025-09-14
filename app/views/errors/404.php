<?php
// app/views/errors/404.php
require_once '../app/views/layouts/header.php';
?>

<div class="container">
    <h1>404 Page Not Found</h1>
    <p>The page you are looking for does not exist.</p>
    <a href="/index.php?page=home">Return to Home</a>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>