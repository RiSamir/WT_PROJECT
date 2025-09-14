<?php
// app/views/student/resume.php
require_once '../app/views/layouts/student_header.php';

// Get resume data from controller
$student_id = $_SESSION['student_id'];
$resumePath = $this->studentModel->getResumePath($student_id);
?>

<div class="card">
  <h3>Resume</h3>
  <form method="POST" enctype="multipart/form-data">
    <input type="file" name="resumeFile" accept="application/pdf" required>
    <button type="submit">Upload Resume</button>
  </form>

  <?php if (!empty($resumePath)): ?>
    <h4>Your Uploaded Resume:</h4>
    <embed src="<?php echo $resumePath; ?>" type="application/pdf" width="100%" height="600px" />
  <?php else: ?>
    <p>No resume uploaded yet.</p>
  <?php endif; ?>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>