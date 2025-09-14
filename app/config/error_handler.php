<?php
// app/config/error_handler.php
class ErrorHandler {
    public static function handleException($exception) {
        error_log("Exception: " . $exception->getMessage());
        
        if (php_sapi_name() === 'cli') {
            echo "Error: " . $exception->getMessage() . "\n";
            return;
        }
        
        http_response_code(500);
        
        // Check if it's an AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            echo json_encode(['error' => 'An internal error occurred']);
            return;
        }
        
        // Show error page
        if (file_exists('../app/views/errors/500.php')) {
            require_once '../app/views/errors/500.php';
        } else {
            echo "<h1>500 Internal Server Error</h1>";
            echo "<p>An error occurred while processing your request.</p>";
            if (ini_get('display_errors')) {
                echo "<pre>" . htmlspecialchars($exception->getMessage()) . "</pre>";
            }
        }
        
        exit;
    }
    
    public static function handleError($errno, $errstr, $errfile, $errline) {
        if (!(error_reporting() & $errno)) {
            return false;
        }
        
        error_log("Error: $errstr in $errfile on line $errline");
        
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
}

// Set error handlers
set_error_handler([ErrorHandler::class, 'handleError']);
set_exception_handler([ErrorHandler::class, 'handleException']);
?>