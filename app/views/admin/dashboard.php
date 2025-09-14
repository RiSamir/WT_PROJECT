<?php
// app/views/admin/dashboard.php
require_once '../app/views/layouts/admin_header.php';

// Get statistics for dashboard
$studentCount = $this->adminModel->getStudentCount();
$teacherCount = count($this->adminModel->getTeachers());
?>

<div class="card">
    <h3>Admin Dashboard</h3>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <h4>Total Students</h4>
            <p class="stat-number"><?php echo $studentCount; ?></p>
        </div>
        
        <div class="stat-card">
            <h4>Total Teachers</h4>
            <p class="stat-number"><?php echo $teacherCount; ?></p>
        </div>
        
        <div class="stat-card">
            <h4>Quick Actions</h4>
            <div class="quick-actions">
                <a href="/admin.php?page=addTeacher" class="btn">Add Teacher</a>
                <a href="/admin.php?page=updateStudent" class="btn">Update Student</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <h3>Recent Activity</h3>
    <p>Dashboard overview content goes here...</p>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>