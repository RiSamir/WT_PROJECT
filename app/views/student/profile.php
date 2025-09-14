<?php
// app/views/student/profile.php
require_once '../app/views/layouts/student_header.php';

// Get profile data from controller
$student_id = $_SESSION['student_id'];
$profile = $this->studentModel->getProfile($student_id);
?>

<div class="card" style="padding:20px; max-width:500px; margin:auto;">
  <h3>Update Profile</h3>
  <form method="POST" style="display:grid; gap:15px;">
    
    <label>Full Name:</label>
    <input type="text" name="fullname" value="<?php echo htmlspecialchars($profile['fullname']); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($profile['email']); ?>" required>

    <label>Username:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($profile['username']); ?>" required>

    <label>Date of Birth:</label>
    <input type="date" name="dob" value="<?php echo htmlspecialchars($profile['dob']); ?>" required>

    <label>New Password (leave blank to keep current):</label>
    <input type="password" name="password" placeholder="Enter new password">

    <button type="submit">Save Changes</button>
  </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>