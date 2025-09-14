<?php
// app/helpers/Validation.php
class Validation {
    public static function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitizeInput'], $input);
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    public static function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    public static function validatePassword($password) {
        // At least 6 characters, 1 letter, 1 number, 1 special character
        return preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{6,}$/', $password);
    }
    
    public static function validateUsername($username) {
        // Letters, numbers, and spaces only
        return preg_match('/^[A-Za-z0-9 ]+$/', $username);
    }
    
    public static function validateFullName($fullname) {
        // At least 3 letters and only letters/spaces
        return preg_match('/^[A-Za-z ]{3,}$/', $fullname);
    }
}
?>