<?php
// public/admin.php
session_start();

// Load configuration and error handling
require_once '../app/config/config.php';
require_once '../app/config/error_handler.php';
require_once '../app/config/csrf.php';

// Load helpers
require_once '../app/helpers/Validation.php';

// Load models and controllers
require_once '../app/models/Database.php';
require_once '../app/models/Admin.php';
require_once '../app/controllers/AdminController.php';

// Check if user is logged in as admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /index.php?page=login");
    exit();
}

// Initialize database connection
try {
    $database = new Database();
    $adminModel = new Admin($database);
} catch (Exception $e) {
    ErrorHandler::handleException($e);
}

// Determine the requested page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Route the request
try {
    $adminController = new AdminController($adminModel);
    
    switch ($page) {
        case 'addTeacher':
            $adminController->addTeacher();
            break;
        case 'updateTeacher':
            $adminController->updateTeacher();
            break;
        case 'deleteTeacher':
            $adminController->deleteTeacher();
            break;
        case 'updateStudent':
            $adminController->updateStudent();
            break;
        case 'deleteStudent':
            $adminController->deleteStudent();
            break;
        case 'profile':
            $adminController->profile();
            break;
        case 'dashboard':
        default:
            $adminController->dashboard();
            break;
    }
} catch (Exception $e) {
    ErrorHandler::handleException($e);
}
?>