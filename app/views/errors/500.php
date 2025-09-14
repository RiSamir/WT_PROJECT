<?php
// app/views/errors/500.php
require_once '../app/views/layouts/header.php';
?>

<div class="container">
    <h1>500 Internal Server Error</h1>
    <p>An error occurred while processing your request.</p>
    <a href="/index.php?page=home">Return to Home</a>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>