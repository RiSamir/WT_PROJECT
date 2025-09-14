<?php
// app/views/admin/add_teacher.php
require_once '../app/views/layouts/admin_header.php';
?>

<div class="card">
  <h3>Add Teacher</h3>
  <form method="POST">
    <input type="text" name="teacher_name" placeholder="Enter teacher name" required>
    <button type="submit" name="add_teacher">Add</button>
  </form>
  <h4>Current Teachers:</h4>
  <ul>
    <?php foreach ($teachers as $t): ?>
      <li><?php echo htmlspecialchars($t); ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>