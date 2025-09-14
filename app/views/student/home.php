<?php
// app/views/student/home.php
require_once '../app/views/layouts/student_header.php';

// Get student data from controller
$student_id = $_SESSION['student_id'];
$profile = $this->studentModel->getProfile($student_id);
?>

<div class="card">
  <h3>Dashboard</h3>
  <form method="POST" enctype="multipart/form-data">
    <div class="dashboard">
      <div class="left">
        <!-- Profile image directly from DB -->
        <img src="<?php echo !empty($profile['profile_img']) ? $profile['profile_img'] : 'https://via.placeholder.com/150'; ?>" alt="Profile Picture">
      </div>
      
      <div class="right">
        <label><strong>About Me:</strong></label>
        <textarea name="about" rows="10" style="width:100%;"><?php echo htmlspecialchars($profile['about_me'] ?? ''); ?></textarea>
      </div>
    </div>

    <div><div><input type="file" name="profilePic"></div></div>

    <div class="project">
        <label><strong>Project 1 Description:</strong></label>
        <textarea name="project1" rows="3" style="width:100%;"><?php echo htmlspecialchars($profile['project1'] ?? ''); ?></textarea>
    </div>

    <div class="project">
        <label><strong>Project 2 Description:</strong></label>
        <textarea name="project2" rows="3" style="width:100%;"><?php echo htmlspecialchars($profile['project2'] ?? ''); ?></textarea>
    </div>

    <button type="submit">Save Profile</button>
  </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>