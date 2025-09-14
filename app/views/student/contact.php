<?php
// app/views/student/contact.php
require_once '../app/views/layouts/student_header.php';

// Get contact data from controller
$student_id = $_SESSION['student_id'];
$contactInfo = $this->studentModel->getContactInfo($student_id);
?>

<div class="card">
  <h3>Contact</h3>
  <form method="POST">
    <p>
      <label><strong>Email:</strong></label><br>
      <input type="email" name="email" value="<?php echo htmlspecialchars($contactInfo['email']); ?>" readonly style="width:100%;">
    </p>
    <p>
      <label><strong>Phone:</strong></label><br>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($contactInfo['phone']); ?>" style="width:100%;" placeholder="Enter your phone number">
    </p>
    <p>
      <label><strong>Address:</strong></label><br>
      <textarea name="address" rows="3" style="width:100%;" placeholder="Enter your address"><?php echo htmlspecialchars($contactInfo['address']); ?></textarea>
    </p>
    <button type="submit">Save Contact Info</button>
  </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>