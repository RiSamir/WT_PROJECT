<?php
// app/views/admin/update_teacher.php
require_once '../app/views/layouts/admin_header.php';
?>

<div class="card">
  <h3>Update Teacher</h3>
  <form method="POST">
    <select name="teacher_index" required>
      <?php foreach ($teachers as $i => $t): ?>
        <option value="<?php echo $i; ?>"><?php echo htmlspecialchars($t); ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="new_teacher_name" placeholder="New teacher name" required>
    <button type="submit" name="update_teacher">Update</button>
  </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>