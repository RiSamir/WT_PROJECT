<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Define base path
define('BASE_PATH', dirname(__DIR__));
session_start();

// Load configuration and error handling
require_once BASE_PATH . '/app/config/config.php';
require_once BASE_PATH . '/app/config/error_handler.php';
require_once BASE_PATH . '/app/config/csrf.php';

// Load helpers
require_once BASE_PATH . '/app/helpers/Validation.php';

// Load models and controllers
require_once BASE_PATH . '/app/models/Database.php';
require_once BASE_PATH . '/app/models/Student.php';
require_once BASE_PATH . '/app/controllers/AuthController.php';
require_once BASE_PATH . '/app/controllers/StudentController.php';

// Initialize database connection
try {
    $database = new Database();
    $studentModel = new Student($database);
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Determine the requested page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Route the request
try {
    switch ($page) {
        case 'login':
            $authController = new AuthController($database);
            $authController->login();
            break;
            
        case 'register':
            $authController = new AuthController($database);
            $authController->register();
            break;
            
        case 'logout':
            $authController = new AuthController($database);
            $authController->logout();
            break;
            
        default:
            if (!isset($_SESSION['student_id'])) {
                header("Location: index.php?page=login");
                exit();
            }
            
            $studentController = new StudentController($studentModel);
            
            switch ($page) {
                case 'home':
                    $studentController->home();
                    break;
                case 'resume':
                    $studentController->resume();
                    break;
                case 'projects':
                    $studentController->projects();
                    break;
                case 'contact':
                    $studentController->contact();
                    break;
                case 'profile':
                    $studentController->profile();
                    break;
                default:
                    $studentController->home();
                    break;
            }
            break;
    }
} catch (Exception $e) {
    // Handle errors
    if (file_exists(BASE_PATH . '/app/views/errors/500.php')) {
        require_once BASE_PATH . '/app/views/errors/500.php';
    } else {
        echo "<h1>500 Internal Server Error</h1>";
        echo "<p>An error occurred: " . $e->getMessage() . "</p>";
    }
}
?>