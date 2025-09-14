<?php
// app/views/student/projects.php
require_once '../app/views/layouts/student_header.php';

// Get project data from controller
$student_id = $_SESSION['student_id'];
// You'll need to implement a method to get project data in your Student model
?>

<div class="card" style="padding:20px;">
  <h3>Projects</h3>

  <form method="POST" enctype="multipart/form-data" style="display:grid; gap:20px;">

    <!-- Project 1 -->
    <div style="display:flex; align-items:flex-start; gap:20px;">
      <div style="width:200px; height:150px; border:1px solid #ccc; display:flex; align-items:center; justify-content:center; position: relative;">
        <input type="file" name="projectImage1" accept="image/*" style="position:absolute; opacity:0; width:100%; height:100%; cursor:pointer;">
        <?php if (!empty($project1_img)): ?>
            <img src="<?php echo $project1_img; ?>" alt="Project 1 Image" 
                 style="width:100%; height:100%; object-fit:cover;">
        <?php endif; ?>
      </div>
      <div style="flex:1;">
        <textarea name="projectDesc1" rows="5" style="width:100%;" placeholder="Write about project 1..."><?php echo htmlspecialchars($project1_desc ?? ''); ?></textarea>
      </div>
    </div>

    <!-- Project 2 -->
    <div style="display:flex; align-items:flex-start; gap:20px;">
      <div style="width:200px; height:150px; border:1px solid #ccc; display:flex; align-items:center; justify-content:center; position: relative;">
        <input type="file" name="projectImage2" accept="image/*" style="position:absolute; opacity:0; width:100%; height:100%; cursor:pointer;">
        <?php if (!empty($project2_img)): ?>
            <img src="<?php echo $project2_img; ?>" alt="Project 2 Image" 
                 style="width:100%; height:100%; object-fit:cover;">
        <?php endif; ?>
      </div>
      <div style="flex:1;">
        <textarea name="projectDesc2" rows="5" style="width:100%;" placeholder="Write about project 2..."><?php echo htmlspecialchars($project2_desc ?? ''); ?></textarea>
      </div>
    </div>

    <button type="submit" style="margin-top:20px;">Save Projects</button>
  </form>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>