<?php
// app/views/admin/delete_teacher.php
require_once '../app/views/layouts/admin_header.php';
?>

<div class="card">
  <h3>Delete Teacher</h3>
  <form method="POST">
    <select name="teacher_index" required>
      <?php foreach ($teachers as $i => $t): ?>
        <option value="<?php echo $i; ?>"><?php echo htmlspecialchars($t); ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" name="delete_teacher">Delete</button>
  </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>