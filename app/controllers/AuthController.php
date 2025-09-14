<?php
// app/controllers/AuthController.php
class AuthController {
    private $db;
    private $studentModel;
    
    public function __construct($database) {
        $this->db = $database;
        $this->studentModel = new Student($database);
    }
    
    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            
            // Check student login
            $student = $this->studentModel->login($username, $password);
            
            if ($student) {
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['username'] = $student['username'];
                $_SESSION['role'] = 'student';
                header("Location: index.php?page=home");
                exit();
            }
            
            // Check admin login
            $stmt = $this->db->admin_conn->prepare(
                "SELECT * FROM admin_login_db WHERE username = ?"
            );
            
            if ($stmt) {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $admin = $result->fetch_assoc();
                    // For admin, we're using plain text password comparison
                    if ($password === $admin['password']) {
                        $_SESSION['admin_id'] = $admin['id'];
                        $_SESSION['username'] = $admin['username'];
                        $_SESSION['role'] = 'admin';
                        header("Location: admin.php?page=dashboard");
                        exit();
                    }
                }
                $stmt->close();
            }
            
            $error = "Invalid Username or Password!";
        }
        
        // Load login view
        require_once '../app/views/auth/login.php';
    }
    
    public function register() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validate and sanitize input
            $fullname = htmlspecialchars(trim($_POST['fullname']));
            $email = htmlspecialchars(trim($_POST['email']));
            $dob = htmlspecialchars(trim($_POST['dob']));
            $username = htmlspecialchars(trim($_POST['username']));
            $password = $_POST['password'];
            $confirmpassword = $_POST['confirmpassword'];
            
            // Basic validation
            if (empty($fullname) || empty($email) || empty($dob) || empty($username) || empty($password)) {
                $error = "All fields are required!";
            } elseif ($password !== $confirmpassword) {
                $error = "Passwords do not match!";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Invalid email format!";
            } else {
                // Check if username already exists
                $checkStmt = $this->db->student_conn->prepare(
                    "SELECT id FROM student_registration_db WHERE username = ?"
                );
                
                if ($checkStmt) {
                    $checkStmt->bind_param("s", $username);
                    $checkStmt->execute();
                    $checkResult = $checkStmt->get_result();
                    
                    if ($checkResult->num_rows > 0) {
                        $error = "Username already exists!";
                    } else {
                        // Hash password
                        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                        
                        // Insert new student
                        $insertStmt = $this->db->student_conn->prepare(
                            "INSERT INTO student_registration_db (fullname, email, dob, username, password) 
                             VALUES (?, ?, ?, ?, ?)"
                        );
                        
                        if ($insertStmt) {
                            $insertStmt->bind_param("sssss", $fullname, $email, $dob, $username, $hashedPassword);
                            
                            if ($insertStmt->execute()) {
                                // Registration successful, redirect to login
                                header("Location: index.php?page=login");
                                exit();
                            } else {
                                $error = "Registration failed: " . $insertStmt->error;
                            }
                            $insertStmt->close();
                        } else {
                            $error = "Database error: " . $this->db->student_conn->error;
                        }
                    }
                    $checkStmt->close();
                } else {
                    $error = "Database error: " . $this->db->student_conn->error;
                }
            }
        }
        
        // Load registration view
        require_once '../app/views/auth/register.php';
    }
    
    public function logout() {
        // Destroy all session variables
        $_SESSION = array();
        
        // Destroy the session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        
        // Redirect to login page
        header("Location: index.php?page=login");
        exit();
    }
    
    /**
     * Validate registration form using JavaScript rules (for consistency)
     */
    private function validateRegistrationForm($fullname, $email, $dob, $username, $password) {
        $errors = [];
        
        // Full name validation: at least 3 letters and only letters/spaces
        if (!preg_match('/^[A-Za-z ]{3,}$/', $fullname)) {
            $errors[] = "Full name must have at least 3 letters and only letters/spaces.";
        }
        
        // Email validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format.";
        }
        
        // Date of birth validation
        if (empty($dob)) {
            $errors[] = "Date of birth is required.";
        }
        
        // Username validation: letters, numbers, and spaces only
        if (!preg_match('/^[A-Za-z0-9 ]+$/', $username)) {
            $errors[] = "Username can contain letters, numbers, and spaces only.";
        }
        
        // Password validation: at least 6 chars with letter, number, special char
        if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password)) {
            $errors[] = "Password must contain letter, number, special character (min 6 chars).";
        }
        
        return $errors;
    }
}
?>