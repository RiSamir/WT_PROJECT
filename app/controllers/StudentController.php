<?php
// app/controllers/StudentController.php (updated)
class StudentController {
    private $studentModel;
    
    public function __construct($studentModel) {
        $this->studentModel = $studentModel;
    }
    
    public function home() {
        if (!isset($_SESSION['student_id'])) {
            header("Location: /index.php?page=login");
            exit();
        }
        
        $student_id = $_SESSION['student_id'];
        $profile = $this->studentModel->getProfile($student_id);
        
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validate CSRF token
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                $error = "Invalid form submission. Please try again.";
                require_once '../app/views/student/home.php';
                return;
            }
            
            $about_me = Validation::sanitizeInput($_POST['about'] ?? '');
            $project1 = Validation::sanitizeInput($_POST['project1'] ?? '');
            $project2 = Validation::sanitizeInput($_POST['project2'] ?? '');
            
            // Handle profile image upload
            $profile_img = $profile['profile_img'] ?? '';
            if (!empty($_FILES['profilePic']['name'])) {
                $uploadResult = $this->handleFileUpload($_FILES['profilePic'], 'image');
                if ($uploadResult['success']) {
                    $profile_img = $uploadResult['file_path'];
                } else {
                    $error = $uploadResult['error'];
                }
            }
            
            // Update profile in database
            if (empty($error) && $this->studentModel->updateHomeProfile($student_id, $about_me, $project1, $project2, $profile_img)) {
                $message = "Profile updated successfully!";
                // Refresh profile data
                $profile = $this->studentModel->getProfile($student_id);
            } else {
                $error = $error ?? "Error updating profile!";
            }
        }
        
        require_once '../app/views/student/home.php';
    }
    
    // Update other methods similarly with CSRF protection and validation
    
    public function profile() {
        if (!isset($_SESSION['student_id'])) {
            header("Location: /index.php?page=login");
            exit();
        }
        
        $student_id = $_SESSION['student_id'];
        $profile = $this->studentModel->getProfile($student_id);
        
        // Handle profile form submission
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validate CSRF token
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                $error = "Invalid form submission. Please try again.";
                require_once '../app/views/student/profile.php';
                return;
            }
            
            $fullname = Validation::sanitizeInput($_POST['fullname'] ?? '');
            $email = Validation::sanitizeInput($_POST['email'] ?? '');
            $username = Validation::sanitizeInput($_POST['username'] ?? '');
            $dob = Validation::sanitizeInput($_POST['dob'] ?? '');
            $password = $_POST['password'] ?? '';
            
            // Validate inputs
            $errors = [];
            
            if (!Validation::validateFullName($fullname)) {
                $errors[] = "Full name must have at least 3 letters and only letters/spaces.";
            }
            
            if (!Validation::validateEmail($email)) {
                $errors[] = "Invalid email format.";
            }
            
            if (!Validation::validateUsername($username)) {
                $errors[] = "Username can contain letters, numbers, and spaces only.";
            }
            
            if (!Validation::validateDate($dob)) {
                $errors[] = "Invalid date format.";
            }
            
            if (!empty($password) && !Validation::validatePassword($password)) {
                $errors[] = "Password must contain at least 6 characters with 1 letter, 1 number, and 1 special character.";
            }
            
            if (empty($errors)) {
                if ($this->studentModel->updateProfileInfo($student_id, $fullname, $email, $username, $dob, $password)) {
                    $message = "Profile updated successfully!";
                    // Refresh profile data
                    $profile = $this->studentModel->getProfile($student_id);
                } else {
                    $error = "Error updating profile!";
                }
            } else {
                $error = implode("<br>", $errors);
            }
        }
        
        require_once '../app/views/student/profile.php';
    }
    
    // ... other methods with similar updates ...
}
?>