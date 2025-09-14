<?php
// app/controllers/AdminController.php
class AdminController {
    private $adminModel;
    
    public function __construct($adminModel) {
        $this->adminModel = $adminModel;
    }
    
    public function dashboard() {
        require_once '../app/views/admin/dashboard.php';
    }
    
    public function addTeacher() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['teacher_name'])) {
            $this->adminModel->addTeacher($_POST['teacher_name']);
            header("Location: /admin.php?page=addTeacher");
            exit();
        }
        
        $teachers = $this->adminModel->getTeachers();
        require_once '../app/views/admin/add_teacher.php';
    }
    
    public function updateTeacher() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['teacher_index'])) {
            $this->adminModel->updateTeacher($_POST['teacher_index'], $_POST['new_teacher_name']);
            header("Location: /admin.php?page=updateTeacher");
            exit();
        }
        
        $teachers = $this->adminModel->getTeachers();
        require_once '../app/views/admin/update_teacher.php';
    }
    
    public function deleteTeacher() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['teacher_index'])) {
            $this->adminModel->deleteTeacher($_POST['teacher_index']);
            header("Location: /admin.php?page=deleteTeacher");
            exit();
        }
        
        $teachers = $this->adminModel->getTeachers();
        require_once '../app/views/admin/delete_teacher.php';
    }
    
    public function updateStudent() {
        $students = $this->adminModel->getAllStudents();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['student_id'])) {
            $data = [
                'name' => $_POST['new_student_name'] ?? '',
                'username' => $_POST['new_student_username'] ?? '',
                'email' => $_POST['new_student_email'] ?? ''
            ];
            
            $this->adminModel->updateStudent($_POST['student_id'], $data);
            header("Location: /admin.php?page=updateStudent&student_id=" . $_POST['student_id']);
            exit();
        }
        
        $selectedStudent = null;
        if (isset($_GET['student_id'])) {
            $selectedStudent = $this->adminModel->getStudent($_GET['student_id']);
        }
        
        require_once '../app/views/admin/update_student.php';
    }
    
    public function deleteStudent() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['student_id'])) {
            $this->adminModel->deleteStudent($_POST['student_id']);
            header("Location: /admin.php?page=deleteStudent");
            exit();
        }
        
        $students = $this->adminModel->getAllStudents();
        require_once '../app/views/admin/delete_student.php';
    }
    
    public function profile() {
        require_once '../app/views/admin/profile.php';
    }
}
?>